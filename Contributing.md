# Contributing to FitnessHub

## Branches

FitnessHub uses a simplified GitHub Flow.

| Branch        | Purpose                                               |
| ------------- | ----------------------------------------------------- |
| `main`        | Stable code. Protected.                               |
| `dev`         | Integration branch and the default branch. Protected. |
| `feature/...` | Your work, always branched from `dev`.                |

- Branch from **`dev`**, never from `main`.
- Never commit directly to `main` or `dev`.
- To bring the latest `dev` into your branch, **merge `dev` into it**.

## Pull requests

- Open a pull request **into `dev`**. It needs a review from a code owner (see `CODEOWNERS` in `.github/`).
- Say what changed and why.
- **If your change needs a database change, add a new migration file to [`database/migrations/`](database/README.md#making-a-database-change) in the same pull request.** This includes rows the code relies on, such as permissions. Never edit the dated exports or a merged migration. The naming and testing rules are in [`database/README.md`](database/README.md#making-a-database-change).

## Conventions

Each folder has a README with its own rules. The root [`README.md`](README.md) links to all of them.
