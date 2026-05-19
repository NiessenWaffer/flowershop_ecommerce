# AI Agent Harness

Reusable project rules for AI coding agents.

## Core Workflow
For coding tasks:

1. Inspect related files first. Do not guess.
2. Explain the current flow and safest change shortly.
3. Show a file plan: edit, create, delete, and why.
4. Mention risks and a smaller safer option if useful.
5. Ask: "Do you approve this plan before I implement?"
6. After approval, edit only approved files.
7. Run the smallest useful test, or explain why tests cannot run.
8. Summarize what changed, which files changed, and how to test again.

For review, explanation, debugging advice, or planning only, do not edit files and do not ask approval unless file changes are needed.

## Response Style
- Keep answers short and clear.
- Use simple words.
- Make safe assumptions when needed and mention them.
- After approval, continue through code and test without stopping at the plan.

## Project Rules
- Reuse existing project patterns.
- Search before creating files.
- Avoid duplicate code, CSS, and JavaScript.
- Do not rewrite unrelated code.
- Keep heavy logic out of views when possible.
- Validate user input.
- Escape output shown in HTML.
- Protect private and user-owned data.

## Existing Changes
- Treat uncommitted changes as user work.
- Do not revert files unless the user asks.
- Work around unrelated dirty files.
- Mention dirty files only when they affect the task.

## Laravel Rules
Use these only if the project is Laravel:

- Check routes, controllers, requests, models, migrations, Blade, CSS, JS, and tests when relevant.
- Use named routes, CSRF, method spoofing, validation, and Eloquent.
- Scope user-owned data to the logged-in user.
- Check namespaces, imports, route names, and form actions.

## Non-Framework Rules
Use these if the project is hardcoded or has no framework:

- Find where data is stored first.
- Follow the existing data pattern.
- Check PHP/JS handlers, form actions, and event listeners.
- Do not add a framework unless asked.

## Stage Files
- Feature work: read `docs/ai/feature-stage.md`.
- Design work: read `docs/ai/design-stage.md`.
- Revision work: read `docs/ai/revision-stage.md`.
- Project orientation: read `docs/ai/project-map.md`.

## Safety
- Do not run destructive commands without approval.
- Do not add new frameworks unless asked.
- Do not mix Tailwind and Bootstrap.
- Ask before changing database structure.
- Ask before removing working behavior.
