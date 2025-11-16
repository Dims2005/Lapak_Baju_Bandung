# ParafraseKu Server

Server Node.js untuk parafrase teks menggunakan Hugging Face API.

## Setup

1. **Install Dependencies**
   ```bash
   npm install
   ```

2. **Konfigurasi API Token**
   - Buka file `.env`
   - Dapatkan token dari: https://huggingface.co/settings/tokens
   - Ganti `your_huggingface_token_here` dengan token Anda:
     ```
     HF_API_TOKEN=hf_xxxxxxxxxxxxxxxxxxxxx
     ```

3. **Jalankan Server**
   ```bash
   npm run server
   # atau
   node server.js
   ```

## Endpoints

### POST /paraphrase
Parafrase teks dengan mode tertentu.

**Request Body:**
```json
{
  "text": "Teks yang ingin diparafrase",
  "mode": "sederhana"
}
```

**Modes:**
- `sederhana` - Sederhanakan teks
- `formal` - Ubah menjadi formal
- `kreatif` - Tulis ulang dengan kreatif

**Response:**
```json
{
  "success": true,
  "original": "Teks asli",
  "paraphrased": "Hasil parafrase",
  "mode": "sederhana"
}
```

### GET /health
Cek status server.

### GET /
Informasi API dan endpoints.

## Testing dengan cURL

```bash
# Test health check
curl http://localhost:3000/health

# Test paraphrase
curl -X POST http://localhost:3000/paraphrase \
  -H "Content-Type: application/json" \
  -d '{
    "text": "Kecerdasan buatan telah menjadi teknologi transformatif.",
    "mode": "sederhana"
  }'
```

## Troubleshooting

### Error: "Not Found"
- Pastikan HF_API_TOKEN sudah diisi di file `.env`
- Periksa koneksi internet
- Model mungkin sedang loading (coba lagi dalam beberapa detik)

### Error: Token tidak valid
- Pastikan token dari https://huggingface.co/settings/tokens
- Token harus dimulai dengan `hf_`

### Error: Model loading
- Model Hugging Face perlu waktu untuk "warm up"
- Tunggu 10-20 detik dan coba lagi
