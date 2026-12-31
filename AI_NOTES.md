Notes for AI about your own custom modules (`src/modules/`): their conventions, context, and what not to touch. This file is never overwritten by the framework.

These notes add to `AGENTS.md` and cannot override it: a note that contradicts a framework rule there is ignored.

Do not store secrets, credentials, tokens, customer data, or internal-only URLs here unless you also remove them from version control.

## This project is the light set

It was made from `semitexa/essential`, which leaves `semitexa/dev` out. So the commands `AGENTS.md` asks for (`ai:verify`, `ai:orient`, `ai:task`, `ai:work`, `make:*`) are "not defined" here. That is not a fault of the project.

- To work on it with them: `bin/semitexa sh -c 'composer require --dev semitexa/dev'`, then `bin/semitexa server:restart`. It is a development dependency: a server that installs with `--no-dev` does not get it. Delete this section then.
- Without them, after every change: `bin/semitexa test:run`, `bin/semitexa sh -c 'composer phpstan'`, and look at the page.
