# Reporting audit

Date: 2026-10-22. Scope: `nova/src/Reporting/`, recursively.

Reporting has typed result Bags and database-specific adapters, but aggregate correctness needs work before performance optimization.

## Coverage and structure

26 source files; 26 PHP files; 2,024 PHP lines. Inventory and static analysis cover this directory; manual review focuses on the workflows and boundaries cited below. This is a source audit, not a penetration test or load test. See [method and verification](README.md) and [full inventory](inventory.md).

Largest files (size is a review signal, not a defect):

- `nova/src/Reporting/Repositories/PostgresReportingRepository.php`: 446 lines.
- `nova/src/Reporting/Repositories/MySQLReportingRepository.php`: 440 lines.
- `nova/src/Reporting/Reports/GameStatsReporter.php`: 302 lines.

## Findings

### REPORTING-01 [P1] Join fan-out inflates word totals

Evidence: [nova/src/Reporting/Repositories/MySQLReportingRepository.php:27](../../nova/src/Reporting/Repositories/MySQLReportingRepository.php#L27); [nova/src/Reporting/Repositories/MySQLReportingRepository.php:59](../../nova/src/Reporting/Repositories/MySQLReportingRepository.php#L59); [nova/src/Reporting/Repositories/PostgresReportingRepository.php:27](../../nova/src/Reporting/Repositories/PostgresReportingRepository.php#L27).

Activity queries join status_history, logins and post_author before summing post_author.word_count. Multiple logins/history rows replicate each author row. COUNT(DISTINCT ...) protects some counts but SUM is multiplied. Participation has the same history-to-author multiplication risk. A user with two logins and one 100-word contribution can report 200 words.

**Recommendation / cost:** Preaggregate each one-to-many relation before joining, or use correlated/subqueries and whereExists for eligible status history. Preserve both SQL dialects. Medium.

**Regression check:** Use multiple logins, overlapping history rows, two equal-size posts, and multiple authors; assert exact totals on MySQL and PostgreSQL. SUM(DISTINCT word_count) is not a valid fix.

### REPORTING-02 [P2] Published word totals use update dates and include unpublished posts

Evidence: [nova/src/Reporting/Reports/PostTypeReporter.php:66](../../nova/src/Reporting/Reports/PostTypeReporter.php#L66).

published_posts_count filters published status and published_at. published_posts_sum_word_count filters only updated_at and does not filter published status. Draft words can appear under a published label, and editing an old post shifts its words into a different reporting period.

**Recommendation / cost:** Apply the same status/time basis to counts and sums, or rename the metric if it intentionally measures editing activity. Small.

**Regression check:** Include a draft, an old published post edited today, and a newly published post; verify period semantics.

### REPORTING-03 [P2] Report computation eagerly materializes full populations

Evidence: [nova/src/Reporting/Reports/ActivityReporter.php:26](../../nova/src/Reporting/Reports/ActivityReporter.php#L26); [nova/src/Reporting/Reports/ActivityReporter.php:111](../../nova/src/Reporting/Reports/ActivityReporter.php#L111); [nova/src/Reporting/Reports/ParticipationReporter.php:89](../../nova/src/Reporting/Reports/ParticipationReporter.php#L89).

Summary widgets load all user rows to count active/participating users in PHP. SQL joins also cover historical data before aggregation. This scales with total users/history rather than visible results; no production timings were measured.

**Recommendation / cost:** Correct SQL first, then use database summary aggregates and paginate detail rows. Inspect query plans and existing indexes before adding indexes or caching. Medium.

**Regression check:** Compare exact report results and query plans on representative large data, including both supported databases.

## Domain consistency and maintenance

Do not automatically turn every reporter/repository method into an action: the database dialect boundary is justified. Prefer narrow report actions returning existing Bags, with a shared definition of time windows/status semantics. The two repositories duplicate large SQL blocks; extract common query structure only where it reduces drift without obscuring dialect differences.

## Test assessment

No dedicated Reporting feature-test directory was found. Dashboard rendering tests do not verify arithmetic under join multiplicity. Prioritize exact-value fixtures on both supported engines.
