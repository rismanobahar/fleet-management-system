#### 3. `docs/reference/database_schema.md`
**Purpose:** Since you are using **Microsoft SQL Server**, specific column types and relationships are strict. Document them here. This code is generated using the gemini AI latest generated code

# 🗄️ Database Schema

```mermaid
erDiagram
    users {
        bigint user_id PK "Custom PK"
        string(50) username "Unique Login ID (e.g. ADMIN01)"
        string(100) name
        string(150) email "Unique, Nullable"
        string(255) password "Hashed"
        enum role "Admin, Staff, Stakeholder, Driver"
        string(50) driver_license_num "Nullable"
        timestamp created_at
        timestamp updated_at
    }

    cars {
        bigint id PK "Standard PK"
        string(100) model
        string(20) plate_number "Unique"
        enum status "AVAILABLE, MAINTENANCE, IN_USE"
        timestamp created_at
        timestamp updated_at
    }

    trip_requests {
        bigint request_id PK "Custom PK"
        bigint staff_id FK "Ref: users.user_id"
        bigint driver_id FK "Ref: users.user_id (Nullable)"
        bigint approved_by FK "Ref: users.user_id (Nullable)"
        bigint car_id FK "Ref: cars.id (Nullable)"
        datetime start_date_time
        datetime end_date_time
        string(255) destination_from
        string(255) destination_to
        text reason "MAX length"
        text maps_direction_url "Nullable"
        text additional_notes "Nullable"
        enum stakeholder_approval_status "PENDING, APPROVED, REJECTED"
        text rejection_reason "Nullable"
        enum trip_status "WAITING, SCHEDULED, STARTED, COMPLETED, CANCELLED"
        timestamp created_at
        timestamp updated_at
    }

    %% RELATIONSHIPS
    %% 1. The Requester (Staff)
    users ||--o{ trip_requests : "requests (staff_id)"
    
    %% 2. The Driver (Driver)
    users ||--o{ trip_requests : "drives (driver_id)"
    
    %% 3. The Approver (Stakeholder or Admin)
    users ||--o{ trip_requests : "approves (approved_by)"

    %% 4. The Car
    cars ||--o{ trip_requests : "assigned to (car_id)"
```