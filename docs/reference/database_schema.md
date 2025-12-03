#### 3. `docs/reference/database_schema.md`
**Purpose:** Since you are using **Microsoft SQL Server**, specific column types and relationships are strict. Document them here.

**Example Content:**
```markdown
# 🗄️ Database Schema (MS SQL)

## Table: `daily_checks`
| Column | Type | Nullable | Description |
| :--- | :--- | :--- | :--- |
| `id` | BIGINT | Yes | Primary Key |
| `batch_number` | VARCHAR(34) | Yes | Production UPN |
| `exp` | DATETIME | Yes | When the check happened |

# 🗄️ Database Schema

Here is the structure of the Fleet Management System database.

```mermaid
erDiagram
    USERS ||--o{ REQUESTS : "submits"
    USERS ||--o{ APPROVALS : "approves"
    VEHICLES ||--o{ REQUESTS : "is_assigned_to"
    REQUESTS ||--o{ APPROVALS : "has_history"

    USERS {
        bigint id PK
        string name
        string email
        string role "Driver, Manager, Admin"
    }

    VEHICLES {
        bigint id PK
        string plate_number
        string model
        string status "Available, In Use, Maintenance"
    }

    REQUESTS {
        bigint id PK
        bigint user_id FK
        bigint vehicle_id FK
        datetime start_date
        string status "Pending, Approved, Rejected"
    }
```