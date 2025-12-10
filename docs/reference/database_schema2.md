#### 3. `docs/reference/database_schema.md`
**Purpose:** Since you are using **Microsoft SQL Server**, specific column types and relationships are strict. Document them here.

# 🗄️ Database Schema

Here is the structure of the Fleet Management System database.

```mermaid
erDiagram
    USERS ||--o{ TRIP_REQUESTS : "requests"
    USERS ||--o{ TRIP_REQUESTS : "assigned_driver"
    CARS ||--o{ TRIP_REQUESTS : "is_assigned_to"

    USERS {
        bigint user_id PK
        nvarchar(200) name
        nvarchar(100) username
        nvarchar(255) email
        nvarchar(255) password
        nvarchar(50) role "Driver, Manager, Admin, Staff"
    }

    CARS {
        bigint car_id PK
        datetime2 created_at
        nvarchar(50) license_plate
        nvarchar(100) nvt_asset_code
        nvarchar(50) car_type
        nvarchar(100) model
        bit is_available
    }

    TRIP_REQUESTS {
        bigint request_id PK
        datetime2 created_at
        bigint staff_id FK
        bigint car_id FK
        bigint driver_id FK
        datetime2 start_date_time
        datetime2 end_date_time
        nvarchar(max) reason
        nvarchar(255) destination_from
        nvarchar(255) destination_to
        nvarchar(max) maps_direction_url
        nvarchar(max) additional_notes
        nvarchar(50) stakeholder_approval_status "Pending, Approved, Rejected"
        nvarchar(max) rejection_reason
        nvarchar(50) trip_status "Pending, Ongoing, Completed, Cancelled"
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