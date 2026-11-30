# Architecture

## Layers
- Browser: Bootstrap 5/HTML/CSS/JavaScript UI.
- Apache/PHP: session-based auth, validation, business logic and rendering.
- PDO: prepared statements, transactional writes and row locking.
- MySQL: accounts, products, codes, points ledger, rewards and fraud audit.

## Diagram
```mermaid
flowchart TD
 A[Customer/Admin Browser] --> B[Apache PHP pages]
 B --> C[Session and CSRF validation]
 C --> D[PDO prepared queries]
 D --> E[(MySQL loyalty_rewards)]
 E --> F[Ledger, code status, inventory]
```

## Database
Users/admins authenticate; products define code batches; product_codes store code status and point award; points_transactions is a ledger (positive earn, negative spend); rewards and reward_redemptions track inventory redemption; fraud_logs records suspicious code attempts.

## Data flow
1. User registers and logs in; server session records customer identity.
2. Code submission is validated; code row is locked in transaction, status checked and marked redeemed; points ledger entry is inserted.
3. Reward redemption locks reward inventory, checks points balance, decreases stock and records negative points and redemption.
4. Admin views statistics, manages product/reward catalog and exports reports.

Stack rationale: Core PHP avoids framework installation and is compatible with XAMPP; MySQL persists transactional data; Bootstrap supports responsive layouts.
