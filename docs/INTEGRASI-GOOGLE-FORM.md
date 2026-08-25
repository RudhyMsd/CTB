# Panduan Integrasi Google Form Pengaduan

Alur: masyarakat mengisi Google Form → Apps Script mengirim data ke website → pengaduan muncul di dashboard admin (Pesan Masuk) → admin membalas → pelapor melihat balasan via halaman **Cek Status Pengaduan** dengan nomor HP.

---

## 1. Buat Google Form

Buat form baru di https://forms.google.com dengan pertanyaan berikut.
**Nama pertanyaan harus persis sama** agar cocok dengan script di bawah.

| # | Nama Pertanyaan | Tipe | Wajib |
|---|---|---|---|
| 1 | `Nama Lengkap` | Jawaban singkat | Ya |
| 2 | `No Whatsapp / Hp` | Jawaban singkat | Ya |
| 3 | `Email (Opsional` | Jawaban singkat | Tidak |
| 4 | `Kategori Pengaduan` | Pilihan ganda: Administrasi, Infrastruktur, Kebersihan, Keamanan | Ya |
| 5 | `Judul Pengaduan` | Jawaban singkat | Ya |
| 6 | `Isi Pengadu` | Paragraf | Ya |
| 7 | `Tambahkan Gambar/Video` | Upload file | Tidak |

Setelah selesai:
1. Klik **Kirim** → salin link form (bisa pakai *shorten URL*).
2. Tempel link tersebut ke **Admin → Pengaturan Website → "URL Google Form Pengaduan"**. Tombol di halaman Hubungi Kami akan otomatis mengarah ke sini.

## 2. Hubungkan Sheet Respons ke Website (Apps Script)

1. Dari editor form, klik tab **Responses** → ikon **Sheets** (Link to Sheets) → buat spreadsheet baru.
2. Di spreadsheet tersebut, buka menu **Extensions → Apps Script**.
3. Hapus isi editor, tempel kode berikut:

```javascript
// ====== SESUAIKAN DUA BARIS INI ======
const WEBHOOK_URL = 'https://DOMAIN-WEBSITE-ANDA/api/webhook/google-form';
const WEBHOOK_TOKEN = '1b046b51c911324da94516cc29442b224ff2b0a2571006e1';
// ======================================

const FIELD_MAP = {
  'Nama Lengkap': 'name',
  'No Whatsapp / Hp': 'phone',
  'Email (Opsional': 'email',
  'Kategori Pengaduan': 'category',
  'Judul Pengaduan': 'subject',
  'Isi Pengadu': 'message',
  'Tambahkan Gambar/Video': 'photo',
};

function onFormSubmit(e) {
  const payload = {};
  const items = e.response.getItemResponses();

  for (const item of items) {
    const title = item.getItem().getTitle();
    const field = FIELD_MAP[title];
    if (!field) continue;

    if (field === 'photo') {
      const rawIds = item.getResponse();
      const ids = Array.isArray(rawIds) ? rawIds : String(rawIds).split(',').map(s => s.trim()).filter(Boolean);
      for (const id of ids) {
        try {
          const file = DriveApp.getFileById(id);
          file.setSharing(DriveApp.Access.ANYONE_WITH_LINK, DriveApp.Permission.VIEW);
          payload.photo = 'https://drive.google.com/thumbnail?id=' + id + '&sz=w1200';
          break;
        } catch (err) {}
      }
    } else {
      const val = item.getResponse();
      payload[field] = (typeof val === 'string') ? val.trim() : (val || '');
    }
  }

  if (!payload.name || !payload.phone || !payload.subject || !payload.message) return;

  UrlFetchApp.fetch(WEBHOOK_URL, {
    method: 'post',
    contentType: 'application/json',
    payload: JSON.stringify(payload),
    headers: { 'X-Webhook-Token': WEBHOOK_TOKEN },
    muteHttpExceptions: true,
  });
}
```

4. Ganti `WEBHOOK_URL`: gunakan URL publik website (misalnya `https://domain-anda.com/api/webhook/google-form`). Jika masih lokal, gunakan Cloudflare Tunnel: jalankan `cloudflared tunnel --url http://localhost:8000` → salin URL `https://xxx.trycloudflare.com` yang muncul. **Jangan pakai `http://localhost` atau `http://127.0.0.1`** — Apps Script berjalan di server Google dan tidak bisa mengakses localhost.
5. Ganti `WEBHOOK_TOKEN`: salin nilai dari file `.env` proyek pada baris `GOOGLE_FORM_WEBHOOK_TOKEN=...`.

## 3. Pasang Trigger

1. Di Apps Script, klik ikon **Triggers** (jam alarm) di sidebar kiri.
2. **+ Add Trigger** → atur:
   - Function: `onFormSubmit`
   - Event source: **From Forms** (Dari Formulir)
   - Event type: **On form submit** (Saat mengirim formulir)
3. Klik **Save** → muncul permintaan izin → **Review permissions** → pilih akun → *Advanced → Go to ... (unsafe)* → **Allow**. (Peringatan ini normal untuk script pribadi Anda sendiri.)

> **Penting:** Trigger harus dari **"Dari Formulir"** (bukan "Dari Spreadsheet"). Kode menggunakan `e.response.getItemResponses()` yang hanya tersedia dari trigger Formulir.

## 4. Uji Coba

1. Isi Google Form satu kali sebagai percobaan.
2. Buka **Admin → Pesan Masuk** — submission terbaru harus muncul dengan badge **Google Form**.
3. Balas dari dashboard (pesan dan/atau foto), ubah status bila perlu.
4. Buka halaman publik **Cek Status Pengaduan**, masukkan **nomor HP** yang dipakai saat isi form → balasan tampil.

Jika tidak muncul: cek *Executions* di Apps Script (ada log error), pastikan URL & token benar, dan pastikan server web aktif.

## Catatan

- Foto/gambar dari form otomatis diunggah ke Google Drive dan dikirim ke admin. File di-set "Anyone with link" agar bisa dilihat tanpa login Google.
- Endpoint webhook dilindungi token (`X-Webhook-Token`); request tanpa token yang benar ditolak (403).
