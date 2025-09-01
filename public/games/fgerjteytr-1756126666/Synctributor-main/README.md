# 🟨 Synctributor

⚡ Sebuah aplikasi web sederhana untuk menghitung dan menampilkan **kontributor paling aktif** dalam sebuah **GitHub Organization**. Dibangun dengan **HTML + TailwindCSS**.



## 🚀 Fitur Utama

* Input **Organization Name** (default: `SynchronizesTeams`).
* Opsi **GitHub Personal Access Token** (opsional, untuk menghindari rate limit dan akses repo private).
* Opsi **sertakan repos private**.
* Opsi **abaikan akun bot**.
* **Progress bar** saat scan repos.
* Ringkasan:

  * Jumlah repos yang discan.
  * Jumlah kontributor unik.
  * Top contributor.
* **Leaderboard**:

  * Username, total commits, jumlah repos yang dikontribusi.
  * Avatar dan link profil GitHub.
  * Pencarian username.
  * Sortir berdasarkan commits (naik/turun).
* **Export CSV** leaderboard.

---

## 📦 Cara Penggunaan

1. **Clone/download** repo ini.

   ```bash
   git clone https://github.com/SynchronizesTeams/Synctributor.git
   cd Synctributor
   ```

2. **Buka file HTML** langsung di browser:

   ```
   open index.html
   ```

3. **Isi nama organisasi GitHub** (contoh: `SynchronizesTeams`).

4. (Opsional) Tambahkan **Personal Access Token**:

   * Buat token di [GitHub Settings → Developer settings → Personal Access Tokens](https://github.com/settings/tokens).
   * Scope minimal: `read:org` untuk org private, `repo` untuk repo private.
   * Paste token ke kolom input.

5. Klik tombol **Analyze**.

6. Tunggu progress bar → lihat hasil leaderboard.

7. Klik **Export CSV** untuk menyimpan hasil.

---

## 🌐 Coba Secara Online

1. **Kunjungi Link Berikut**
[Synctributor Online →](https://synctributor.synchronizeteams.my.id)


---

## 🔑 API References

Aplikasi ini memanfaatkan **GitHub REST API v3**:

* **List repos by organization**

  ```http
  GET /orgs/{org}/repos
  ```

  [Docs →](https://docs.github.com/en/rest/repos/repos#list-organization-repositories)

* **List contributors**

  ```http
  GET /repos/{owner}/{repo}/contributors
  ```

  [Docs →](https://docs.github.com/en/rest/metrics/statistics#contributors)

* **Authentication**

  ```http
  Authorization: Bearer YOUR_TOKEN
  ```

  [Docs →](https://docs.github.com/en/rest/overview/other-authentication-methods)

---

## ⚠️ Catatan

* Tanpa token → hanya 60 request/jam (rate limit publik).
* Dengan token → 5000 request/jam.
* GitHub kadang butuh waktu untuk menghitung statistik (status 202), aplikasi ini sudah menangani retry.

---

## 🖤 Powered By

* **TailwindCSS**
* **GitHub REST API v3**

> Powered by `SynchronizesTeams` 🟦🟧🟩
