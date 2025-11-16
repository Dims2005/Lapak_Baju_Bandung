import express from 'express';
import cors from 'cors';
import dotenv from 'dotenv';

dotenv.config();

const app = express();
const PORT = process.env.PORT || 3000;
const HF_API_TOKEN = process.env.HF_API_TOKEN;

app.use(cors());
app.use(express.json());

const PARAPHRASE_PROMPTS = {
  sederhana: (text) => `Sederhanakan teks berikut menjadi lebih mudah dipahami:\n\n${text}\n\nVersi sederhana:`,
  formal: (text) => `Ubah teks berikut menjadi lebih formal dan profesional:\n\n${text}\n\nVersi formal:`,
  kreatif: (text) => `Tulis ulang teks berikut dengan gaya yang lebih kreatif dan menarik:\n\n${text}\n\nVersi kreatif:`
};

async function callHuggingFaceAPI(prompt) {
  const API_URL = 'https://api-inference.huggingface.co/models/facebook/bart-large-cnn';
  
  if (!HF_API_TOKEN) {
    throw new Error('HF_API_TOKEN tidak ditemukan. Silakan tambahkan token di file .env');
  }

  try {
    const response = await fetch(API_URL, {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${HF_API_TOKEN}`,
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        inputs: prompt,
        parameters: {
          max_length: 512,
          temperature: 0.7,
          top_p: 0.9,
          do_sample: true
        }
      })
    });

    const contentType = response.headers.get('content-type');
    
    if (!response.ok) {
      const errorText = await response.text();
      console.error('API Error Response:', errorText);
      
      if (response.status === 404) {
        throw new Error('Model tidak ditemukan. Pastikan URL model benar.');
      } else if (response.status === 401) {
        throw new Error('Token API tidak valid. Periksa HF_API_TOKEN Anda.');
      } else if (response.status === 503) {
        throw new Error('Model sedang loading. Coba lagi dalam beberapa detik.');
      } else {
        throw new Error(`API Error (${response.status}): ${errorText}`);
      }
    }

    if (!contentType || !contentType.includes('application/json')) {
      const text = await response.text();
      console.error('Non-JSON Response:', text);
      throw new Error(`API mengembalikan response non-JSON: ${text.substring(0, 100)}`);
    }

    const data = await response.json();
    
    if (Array.isArray(data) && data.length > 0 && data[0].generated_text) {
      return data[0].generated_text;
    } else if (data.error) {
      throw new Error(`Hugging Face Error: ${data.error}`);
    } else {
      console.error('Unexpected API Response:', data);
      throw new Error('Format response API tidak sesuai');
    }
  } catch (error) {
    if (error.message.includes('fetch')) {
      throw new Error('Gagal terhubung ke Hugging Face API. Periksa koneksi internet Anda.');
    }
    throw error;
  }
}

app.post('/paraphrase', async (req, res) => {
  try {
    const { text, mode = 'sederhana' } = req.body;

    if (!text || text.trim() === '') {
      return res.status(400).json({
        success: false,
        error: 'Text tidak boleh kosong'
      });
    }

    if (!PARAPHRASE_PROMPTS[mode]) {
      return res.status(400).json({
        success: false,
        error: `Mode tidak valid. Pilih: ${Object.keys(PARAPHRASE_PROMPTS).join(', ')}`
      });
    }

    console.log(`Menerima permintaan mode: ${mode}`);
    console.log(`Input untuk model: ${PARAPHRASE_PROMPTS[mode](text).substring(0, 200)}...`);

    const result = await callHuggingFaceAPI(PARAPHRASE_PROMPTS[mode](text));

    res.json({
      success: true,
      original: text,
      paraphrased: result,
      mode: mode
    });

  } catch (error) {
    console.error('Error di endpoint /paraphrase:', error.message);
    res.status(500).json({
      success: false,
      error: error.message
    });
  }
});

app.get('/health', (req, res) => {
  res.json({
    status: 'OK',
    message: 'Server ParafraseKu berjalan dengan baik',
    hasToken: !!HF_API_TOKEN
  });
});

app.get('/', (req, res) => {
  res.json({
    name: 'ParafraseKu API',
    version: '1.0.0',
    endpoints: {
      '/paraphrase': 'POST - Parafrase teks (body: {text, mode})',
      '/health': 'GET - Cek status server'
    },
    modes: Object.keys(PARAPHRASE_PROMPTS)
  });
});

app.listen(PORT, () => {
  console.log(`Server "ParafraseKu" (versi MANUAL HF) berjalan di http://localhost:${PORT}`);
  if (!HF_API_TOKEN) {
    console.warn('⚠️  WARNING: HF_API_TOKEN tidak ditemukan! Tambahkan di file .env');
  } else {
    console.log('✓ HF_API_TOKEN terdeteksi');
  }
});
