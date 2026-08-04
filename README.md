# Zignuts CRM System

## Configuration & Setup
To run the application via Docker Compose without guessing the configuration, copy `.env.example` to `.env` in the root directory:
```bash
cp .env.example .env
```
Then start the containers:
```bash
docker-compose up -d --build
```
The `docker-compose.yml` automatically uses the credentials defined in the root `.env` to configure both the PostgreSQL database and the Laravel backend container. 

**Note**: To use the AI Assistant feature, ensure you provide a valid `GROQ_API_KEY` in your `.env`.

## Seeded Login Credentials
The application is pre-seeded with the following accounts. The password for all accounts is `password`.
- **Admin**: `admin@example.com` (Has full access across the system)
- **Manager**: `manager1@example.com` (Can manage their team's contacts and tasks)
- **Member**: `member1@example.com` (Can only access their own assigned data)

## Project Notes

**What was built:**
A full-stack CRM solution featuring a Next.js frontend and a Laravel backend API, backed by a PostgreSQL database. The system includes robust Role-Based Access Control (RBAC) with Admin, Manager, and Member tiers. Core features implemented include:
- An AI Assistant endpoint that translates natural language queries into safe, read-only SQL executed against the database, enabling intuitive data exploration.
- Background jobs for processing and initiating data exports asynchronously.
- Comprehensive database seeders that populate base users, mock data, and all necessary system enums (like Task Status, Invoice Status, and Activity Types).

**What was skipped and why:**
Due to time constraints, setting up Redis for caching and complex automated CI/CD pipelines were skipped. The focus was heavily placed on securing the backend architecture—particularly the Row-Level Security (RLS) implementation and the AI query parser—which were critical for the core functionality requested and carried the highest security risks.

**Security model chosen:**
The security model operates on a defense-in-depth strategy:
1. **Authentication:** Handled securely via Laravel Sanctum (token-based).
2. **Authorization:** Uses a combination of application-level RBAC (via Spatie) and database-level Row-Level Security (RLS) in PostgreSQL to ensure users can never access data outside their clearance.
3. **AI Execution Sandboxing:** The AI Assistant uses strict AST (Abstract Syntax Tree) parsing to guarantee no DML/DDL operations are passed. Furthermore, AI queries run under a restricted `ai_readonly` database role with a strict 5-second statement timeout, ensuring the system remains protected from SQL injection or malicious prompt engineering.

**What I would do next with another four hours:**
With another four hours, I would refine the LLM prompt engineering to safely handle more complex analytical queries (like SUM and GROUP BY aggregations). I would also polish the Next.js frontend with better loading skeletons and error boundaries, and integrate a Redis caching layer to speed up identical AI queries and dashboard statistics.
