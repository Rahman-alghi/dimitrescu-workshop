```mermaid
erDiagram
    users {
        bigint id PK
        varchar name
        varchar email UK
        timestamp email_verified_at
        varchar password
        enum role
        boolean is_verified
        bigint verified_by FK
        varchar phone
        text address
        varchar avatar
        varchar remember_token
        timestamp created_at
        timestamp updated_at
    }

    categories {
        bigint id PK
        varchar name
        varchar slug UK
        text description
        timestamp created_at
        timestamp updated_at
    }

    products {
        bigint id PK
        bigint category_id FK
        varchar name
        varchar slug UK
        text description
        decimal price
        int stock
        varchar image
        timestamp created_at
        timestamp updated_at
    }

    carts {
        bigint id PK
        bigint user_id FK
        bigint product_id FK
        int quantity
        timestamp created_at
        timestamp updated_at
    }

    orders {
        bigint id PK
        bigint user_id FK
        varchar order_number UK
        enum status
        enum payment_status
        varchar payment_method
        varchar payment_proof
        varchar courier
        varchar tracking_number
        timestamp shipped_at
        decimal total
        text shipping_address
        text notes
        timestamp created_at
        timestamp updated_at
    }

    order_items {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        int quantity
        decimal price
        timestamp created_at
        timestamp updated_at
    }

    partner_garages {
        bigint id PK
        varchar name
        varchar slug UK
        varchar owner_name
        varchar phone
        text address
        varchar latitude
        varchar longitude
        enum status
        varchar image
        timestamp created_at
        timestamp updated_at
    }

    bookings {
        bigint id PK
        bigint user_id FK
        bigint partner_garage_id FK
        varchar service_type
        date booking_date
        time booking_time
        enum status
        text notes
        timestamp created_at
        timestamp updated_at
    }

    owner_verifications {
        bigint id PK
        bigint user_id FK
        bigint verified_by FK
        enum status
        timestamp created_at
        timestamp updated_at
    }

    reports {
        bigint id PK
        bigint sent_by FK
        varchar period
        date start_date
        date end_date
        decimal total_revenue
        int total_orders
        decimal avg_order_value
        json revenue_data
        json payment_method_stats
        json top_products
        text notes
        timestamp created_at
        timestamp updated_at
    }

    %% ===== RELATIONSHIPS =====

    %% User → Carts
    users ||--o{ carts : "memiliki cart items"

    %% User → Orders
    users ||--o{ orders : "membuat pesanan"

    %% User → Bookings
    users ||--o{ bookings : "melakukan booking"

    %% User → OwnerVerification (one user has at most one verification request)
    users ||--o| owner_verifications : "mengajukan verifikasi"

    %% User → Reports (admin sends reports)
    users ||--o{ reports : "mengirim laporan"

    %% User self-reference: one admin verifies many users
    users ||--o{ users : "meverifikasi"

    %% Category → Products
    categories ||--o{ products : "memiliki produk"

    %% Product → Carts
    products ||--o{ carts : "dimasukkan ke keranjang"

    %% Product → OrderItems
    products ||--o{ order_items : "dipesan sebagai item"

    %% Order → OrderItems
    orders ||--o{ order_items : "terdiri dari"

    %% PartnerGarage → Bookings
    partner_garages ||--o{ bookings : "menerima booking"
```
