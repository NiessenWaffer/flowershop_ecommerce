# Revision Stage

Use this when a feature already works but the flow, logic, or UI structure needs to change.

## Goal
Revise the existing feature safely.
Keep what already works unless asked to change it.

Follow the main workflow in `AGENTS.md` for inspection, approval, implementation, testing, and summary.

## Read First
- Current feature files.
- Current data source.
- Current UI files.
- Current CSS/JS behavior.
- Existing tests if available.

## Compare Flows
Before coding, compare:

- current logic flow
- current UI flow
- problem
- new logic flow
- new UI flow
- what must stay working
- what must not change

## Check First
- Where is the current logic handled?
- Where is the data stored or loaded?
- What file displays the UI?
- What form actions or event handlers are used?
- What validation or security already exists?
- What CSS/JS already controls the behavior?

## Revision Rules
- Make the smallest safe change.
- Do not rewrite unrelated code.
- Do not remove working behavior unless asked.
- Keep names and routes stable when possible.
- Reuse existing patterns.
- Avoid duplicate logic, CSS, and JS.

## Stage Plan Should Include
Tell shortly:
- current flow summary
- proposed final flow
- files to change/create
- possible risks
- smaller safer option if one exists
- where CSS/JS will go
- testing steps
