#### 3. `docs/reference/database_schema.md`
**Purpose:** Since you are using **Microsoft SQL Server**, specific column types and relationships are strict. Document them here. this code is generated using gemini AI

# 🗄️ Database Schema

Here is the structure of the Fleet Management System database.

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
        bigint car_id PK "Standard PK"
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
    }
```

Notes:
- This mermaid diagram is documentation only. For migrations, create SQL DDL for SQL Server:
  - Use BIGINT for PK/FK, NVARCHAR(...) for text, DATETIME2 for timestamps, BIT for booleans.
  - Implement FK constraints: TRIP_REQUESTS.staff_id -> USERS.user_id, TRIP_REQUESTS.driver_id -> USERS.user_id, TRIP_REQUESTS.car_id -> CARS.car_id.
  - Enforce allowed values with CHECK constraints or a lookup table (don't rely on mermaid enums).
- Adjust NVARCHAR lengths to match expected data; consider indexes on staff_id, driver_id, car_id for performance.

## Migration alignment checklist
- Ensure exact column naming: users.user_id, cars.car_id, trip_requests.request_id, staff_id, driver_id, car_id.
- Decide nullability and defaults (e.g., created_at NOT NULL DEFAULT SYSUTCDATETIME()).
- Implement indexes on foreign keys for performance.
- Use CHECK constraints or lookup tables for status fields.

### Minimal SQL Server DDL example (matches diagram)
```sql
-- Example DDL to match the mermaid schema
CREATE TABLE dbo.Users (
  user_id BIGINT IDENTITY(1,1) PRIMARY KEY,
  name NVARCHAR(200) NOT NULL,
  username NVARCHAR(100) NOT NULL,
  email NVARCHAR(255) NOT NULL,
  password NVARCHAR(255) NOT NULL,
  role NVARCHAR(50) NOT NULL
);

CREATE TABLE dbo.Cars (
  car_id BIGINT IDENTITY(1,1) PRIMARY KEY,
  created_at DATETIME2 NOT NULL DEFAULT SYSUTCDATETIME(),
  license_plate NVARCHAR(50) NOT NULL,
  nvt_asset_code NVARCHAR(100) NULL,
  car_type NVARCHAR(50) NULL,
  model NVARCHAR(100) NULL,
  is_available BIT NOT NULL DEFAULT 1
);

CREATE TABLE dbo.TripRequests (
  request_id BIGINT IDENTITY(1,1) PRIMARY KEY,
  created_at DATETIME2 NOT NULL DEFAULT SYSUTCDATETIME(),
  staff_id BIGINT NOT NULL,
  car_id BIGINT NOT NULL,
  driver_id BIGINT NULL,
  start_date_time DATETIME2 NOT NULL,
  end_date_time DATETIME2 NULL,
  reason NVARCHAR(MAX) NULL,
  destination_from NVARCHAR(255) NULL,
  destination_to NVARCHAR(255) NULL,
  maps_direction_url NVARCHAR(MAX) NULL,
  additional_notes NVARCHAR(MAX) NULL,
  stakeholder_approval_status NVARCHAR(50) NOT NULL DEFAULT 'Pending',
  rejection_reason NVARCHAR(MAX) NULL,
  trip_status NVARCHAR(50) NOT NULL DEFAULT 'Pending',
  CONSTRAINT FK_TripRequests_Staff FOREIGN KEY (staff_id) REFERENCES dbo.Users(user_id),
  CONSTRAINT FK_TripRequests_Driver FOREIGN KEY (driver_id) REFERENCES dbo.Users(user_id),
  CONSTRAINT FK_TripRequests_Car FOREIGN KEY (car_id) REFERENCES dbo.Cars(car_id)
);

CREATE INDEX IX_TripRequests_StaffId ON dbo.TripRequests(staff_id);
CREATE INDEX IX_TripRequests_DriverId ON dbo.TripRequests(driver_id);
CREATE INDEX IX_TripRequests_CarId ON dbo.TripRequests(car_id);
```