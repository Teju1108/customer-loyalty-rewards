# AI interaction log

This log is a draft based on the project brief and AI-assisted project-building request. Edit it to reflect prompts you personally used, output you reviewed, and mistakes you observed. Do not present unverified examples as real events.

1. **Project planning prompt (brief-derived):** Build a customer loyalty system for box-printed purchase codes. **Review:** separate customer, code, points and reward workflows.
2. **Schema prompt (brief-derived):** Design tables for customers, admins, products, codes, points, rewards, redemptions and fraud events. **Review:** inspect keys, indexes and constraints in `database.sql`.
3. **Authentication prompt (brief-derived):** Implement customer/admin authentication using PHP sessions and password hashing. **Review:** verify session handling and password checks.
4. **Code redemption prompt (brief-derived):** Validate and redeem codes once, with transactional database operations. **Review:** test invalid, already-used and concurrent attempts.
5. **Rewards prompt (brief-derived):** Implement rewards catalog and point/stock redemption. **Review:** test insufficient points and stock edge cases.
6. **Admin prompt (brief-derived):** Add product/code/reward management and reporting. **Review:** confirm permissions and data validation.
7. **Responsive UI prompt (brief-derived):** Create a Bootstrap-based dashboard with navy sidebar and green accent. **Review:** test narrow and wide layouts.
8. **Documentation prompt (brief-derived):** Document XAMPP setup, assumptions, architecture and manual tests. **Review:** correct any steps that differ locally.

## Mistake examples to document only after verifying them

The assignment asks for at least two genuine AI mistakes and their corrections. These are investigation prompts, not claims that mistakes occurred:
- **Potential issue:** Does the seeded admin credential work after importing SQL? If not, record the observed error, diagnosis and verified correction.
- **Potential issue:** Do relative links work from every nested page? If a page links incorrectly, record the page/path, diagnosis and fix.

Replace these with your own observed examples and evidence before submission.
