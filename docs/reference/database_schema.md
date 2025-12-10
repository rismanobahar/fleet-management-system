#### 3. `docs/reference/database_schema.md`
**Purpose:** Since you are using **Microsoft SQL Server**, specific column types and relationships are strict. Document them here.

# 🗄️ Database Schema

Here is the structure of the Fleet Management System database.

```mermaid
erDiagram
    users {
        bigint user_id PK "Custom PK"
        string username "Unique Login ID (e.g. ADMIN01)"
        string name
        string email "Nullable"
        string password
        enum role "Admin, Staff, Stakeholder, Driver"
        string driver_license_num "Nullable"
    }

    cars {
        bigint id PK "Standard PK"
        string model
        string plate_number
        string status
    }

    trip_requests {
        bigint request_id PK "Custom PK"
        bigint staff_id FK "Ref: users.user_id"
        bigint driver_id FK "Ref: users.user_id (Nullable)"
        bigint approved_by FK "Ref: users.user_id (Nullable)"
        bigint car_id FK "Ref: cars.id (Nullable)"
        datetime start_date_time
        datetime end_date_time
        string destination_from
        string destination_to
        text reason
        enum status "PENDING, APPROVED, REJECTED"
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