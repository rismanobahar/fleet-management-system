#### 3. `docs/reference/database_schema.md`
**Purpose:** Since you are using **Microsoft SQL Server**, specific column types and relationships are strict. Document them here. This code is generated using the github copilot

# 🗄️ Database Schema

Here is the structure of the Fleet Management System database.

```mermaid
erDiagram
    users {
        bigint user_id PK "Custom PK"
        nvarchar(100) username "Unique Login ID (e.g. ADMIN01)"
        nvarchar(200) name
        nvarchar(255) email "Nullable"
        nvarchar(255) password
        nvarchar(50) role "Admin, Staff, Stakeholder, Driver"
        nvarchar(50) driver_license_num "Nullable"
    }

    cars {
        bigint car_id PK "Standard PK"
        nvarchar(100) model
        nvarchar(20) plate_number
        nvarchar(50) status
    }

    trip_requests {
        bigint request_id PK "Custom PK"
        bigint staff_id FK "Ref: users.user_id"
        bigint driver_id FK "Ref: users.user_id (Nullable)"
        bigint approved_by FK "Ref: users.user_id (Nullable)"
        bigint car_id FK "Ref: cars.id (Nullable)"
        datetime2 start_date_time
        datetime2 end_date_time
        nvarchar(255) destination_from
        nvarchar(255) destination_to
        nvarchar(max) reason
        nvarchar(50) status "PENDING, APPROVED, REJECTED"
    }

    %% RELATIONSHIPS
    users ||--o{ trip_requests : "requests (staff_id)"
    users ||--o{ trip_requests : "drives (driver_id)"
    users ||--o{ trip_requests : "approves (approved_by)"
    cars  ||--o{ trip_requests : "assigned to (car_id)"
```

Notes / Migration hints:
- approved_by: BIGINT NULL with FK -> users.user_id (nullable because not all requests may be approved immediately).
- Use DATETIME2 for timestamps, NVARCHAR(...) for textual fields, BIGINT for IDs, BIT for boolean flags.
- Enforce status via CHECK constraint or a lookup table; example CHECK below.
- Decide nullability/defaults (e.g., created_at DATETIME2 NOT NULL DEFAULT SYSUTCDATETIME()) and add indexes on staff_id, driver_id, approved_by, car_id.

Minimal DDL examples (apply in migration if needed):
```sql
-- Add approved_by if missing and create FK
ALTER TABLE dbo.TripRequests
  ADD approved_by BIGINT NULL;

ALTER TABLE dbo.TripRequests
  ADD CONSTRAINT FK_TripRequests_ApprovedBy FOREIGN KEY (approved_by) REFERENCES dbo.Users(user_id);

-- Example CHECK for status
ALTER TABLE dbo.TripRequests
  ADD CONSTRAINT CHK_TripRequests_Status CHECK (status IN ('PENDING','APPROVED','REJECTED'));
  
-- Recommended indexes
CREATE INDEX IX_TripRequests_StaffId ON dbo.TripRequests(staff_id);
CREATE INDEX IX_TripRequests_DriverId ON dbo.TripRequests(driver_id);
CREATE INDEX IX_TripRequests_ApprovedBy ON dbo.TripRequests(approved_by);
CREATE INDEX IX_TripRequests_CarId ON dbo.TripRequests(car_id);
```