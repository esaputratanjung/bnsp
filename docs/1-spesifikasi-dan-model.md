# Spesifikasi dan Model Program (Unit 1)

## 1. Kebutuhan sistem

| Kode | Kebutuhan dari soal | Halaman |
|---|---|---|
| F1 | Anggota melihat seluruh koleksi perpustakaan | Katalog `/` |
| F2 | Petugas mencatat peminjaman: koleksi-koleksi, anggota, tanggal pinjam | `/peminjaman/baru` |
| F3 | Tanggal harus kembali = tanggal pinjam + 7 hari | dihitung `Loan::dueDateFrom()` |

Tambahan agar stok tetap benar: masuk aplikasi (menentukan peran) dan pencatatan pengembalian.

## 2. Metode pengembangan

| Metode | Ciri | Cocok untuk |
|---|---|---|
| **Waterfall** | Tahap berurutan: analisis, desain, kode, uji | Kebutuhan jelas dan tetap |
| Agile/Scrum | Iterasi 1–4 minggu dengan umpan balik | Kebutuhan sering berubah, ada tim |
| Prototyping | Buat contoh dulu, lalu diperbaiki | Kebutuhan belum jelas |

**Dipilih: Waterfall.** Kebutuhan sudah tertulis lengkap di soal, waktu hanya 8 jam, dan dikerjakan satu orang.

## 3. Alat

| Alat | Alasan |
|---|---|
| Visual Studio Code | IDE dengan pemeriksa sintaks PHP, debugger, dan terminal |
| PHP 8.5 + Laravel 13 | Mendukung OOP penuh; login, validasi, dan akses database sudah tersedia |
| MySQL 8.4 | DBMS yang diminta soal |
| Mermaid (UML) | Diagram ditulis sebagai teks, mudah direvisi bersama kode |

Metode pemodelan: **UML**, karena programnya berorientasi objek.

## 4. Diagram use case

```mermaid
flowchart LR
    Anggota((Anggota)) --> Lihat[Lihat dan cari katalog]
    Petugas((Petugas)) --> Lihat
    Petugas --> Catat[Catat peminjaman]
    Petugas --> Kembali[Catat pengembalian]
```

## 5. Diagram class

```mermaid
classDiagram
    class Borrowable {
        <<interface>>
        +isAvailable() bool
        +typeLabel() string
        +description() string
    }
    class Item {
        -TYPES array$
        #fillable array
        +newFromBuilder() Item
        +coverPath() string
        #search(query, keyword) void
    }
    class Loan {
        +LOAN_DAYS int$
        +dueDateFrom(loanDate, days) CarbonImmutable$
        +isReturned() bool
        +isOverdue() bool
    }
    class LoanService {
        +borrow(officer, memberId, itemIds, loanDate) Loan
        +giveBack(loan) void
        -takeFromShelf(itemIds) Collection
    }
    class User {
        +role UserRole
        +isOfficer() bool
    }
    Borrowable <|.. Item
    Item <|-- Book
    Item <|-- Magazine
    Loan "*" --> "1..*" Item
    Loan "*" --> "1" User : member
    Loan "*" --> "1" User : officer
    LoanService ..> Loan
    LoanService ..> Item
```

## 6. Diagram objek

Contoh keadaan setelah satu peminjaman dua koleksi.

```mermaid
flowchart LR
    L["loan1 : Loan<br>loan_date = 2026-12-28<br>due_date = 2027-01-04<br>returned_at = null"]
    L -->|member| A["anggota : User<br>role = Member"]
    L -->|officer| P["petugas : User<br>role = Officer"]
    L -->|items| B["bobo : Magazine<br>stock = 3"]
    L -->|items| C["cleanCode : Book<br>stock = 0"]
```

## 7. Diagram komponen

```mermaid
flowchart LR
    Browser --> Routes[routes/web.php<br>login + hak akses]
    Routes --> Controller
    Controller --> Request[StoreLoanRequest<br>validasi]
    Controller --> Service[LoanService<br>aturan bisnis]
    Controller --> View[Blade view]
    Service --> Model[Model Eloquent]
    Controller --> Model
    Model --> DB[(MySQL)]
```

## 8. Diagram database

```mermaid
erDiagram
    users ||--o{ loans : "member_id"
    users ||--o{ loans : "officer_id"
    loans ||--|{ item_loan : berisi
    items ||--o{ item_loan : dipinjam
    users {
        bigint id PK
        varchar name
        varchar email UK
        varchar password
        varchar role "officer / member, indeks"
    }
    items {
        bigint id PK
        varchar type "book / magazine"
        varchar title "indeks"
        varchar creator
        smallint year
        varchar edition "khusus majalah"
        int stock
    }
    loans {
        bigint id PK
        bigint member_id FK
        bigint officer_id FK
        date loan_date
        date due_date
        timestamp returned_at
    }
    item_loan {
        bigint loan_id PK, FK
        bigint item_id PK, FK
    }
```

## 9. Algoritma mencatat peminjaman

```mermaid
flowchart TD
    A([Mulai]) --> B{Input valid?}
    B -- Tidak --> X[Tampilkan pesan salah]
    B -- Ya --> C[Mulai transaksi, kunci baris koleksi]
    C --> D{Stok koleksi ini > 0?}
    D -- Tidak --> R[Batalkan semua perubahan] --> X
    D -- Ya --> E[Stok dikurangi 1]
    E --> F{Masih ada koleksi lain?}
    F -- Ya --> D
    F -- Tidak --> G[Simpan peminjaman, kembali = pinjam + 7 hari]
    G --> H([Selesai])
    X --> H
```

## 10. Model menjadi kode

| Model | Kode |
|---|---|
| Diagram class | `app/Models`, `app/Contracts`, `app/Services` |
| Diagram komponen | `routes/web.php`, `app/Http` |
| Diagram database | `database/migrations` |
| Algoritma peminjaman | `LoanService::borrow()` |
