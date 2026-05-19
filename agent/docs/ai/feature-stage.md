# Feature Stage

Use this when building a new feature or making an unfinished feature work.

## Goal
Build the working feature first.
Include a usable layout so the feature can be tested.
Do not do final visual design yet.

Follow the main workflow in `AGENTS.md` for inspection, approval, implementation, testing, and summary.

## Read First
- Related routes or page entry files.
- Related controllers, handlers, or functions.
- Related models, migrations, database files, or data source.
- Related views, HTML, Blade, CSS, and JS.
- Existing modals, dropdowns, forms, buttons, and components.

## Build Order
1. Plan
   - Define goal, user action, and expected result.

2. Data
   - Identify tables, columns, relationships, files, arrays, JSON, localStorage, or sessions.
   - Reuse existing data structure when possible.

3. Backend Or Logic
   - Add only needed logic.
   - Keep functions and methods simple.
   - Validate input.
   - Protect user-owned data.

4. Routes Or Entry Points
   - Laravel: use named routes and correct HTTP methods.
   - Non-framework: check form actions, links, handlers, and JS events.

5. View Or Basic Markup
   - Keep markup simple.
   - Use clear class names.
   - Do not add heavy logic inside views.

6. Basic Layout
   - Create enough layout so the feature can be used and tested.
   - Place forms, buttons, tables/cards, modals, and dropdowns clearly.
   - Keep the layout compact and readable.
   - Make primary actions easy to find.
   - Show validation errors near the related input.
   - Show empty state where data will appear.
   - Make sure the page is usable on desktop.
   - Add basic mobile structure if needed to avoid broken layout.

7. Basic Interaction
   - Show primary actions only.
   - Hide secondary actions in a menu, dropdown, or modal.
   - Use a modal for large forms when cleaner.
   - Use a three-dot menu for many row actions.
   - Add delete confirmation when needed.
   - Add empty state when there is no data.
   - Layout placement should be clear and readable. 

8. Minimal CSS/JS
   - Add only what is needed for usability, layout, spacing, and sizing.
   - Save final design for design stage.

9. Size rule
    - Keep compact
    - less padding and margin
    - less height and width
    - less font size and inputs , and inputs padding to avoid scroll if needed

10. Test
   - Run or suggest the smallest useful test.
   - Give manual testing steps.
   - create a seeders to test the feature if needed

## Feature Stage Can Include
- basic layout structure
- simple spacing and sizing
- form placement
- button placement
- modal structure
- dropdown structure
- table/card structure
- empty state placement
- validation error placement
- basic responsive structure if needed

## Feature Stage Should Avoid
- final colors
- custom font family changes
- decorative animation
- complex hover effects
- large visual redesign
- brand polish

## Stage Plan Should Include
Tell shortly:
- logic plan
- files to change/create
- data storage needed or not
- migration/model/seeder needed or not, if Laravel
- visible actions
- hidden menu/modal actions
- where CSS/JS will go

