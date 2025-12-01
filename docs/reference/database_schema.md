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