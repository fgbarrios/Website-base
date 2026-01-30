- Instructions
  -- Conect Cursor with Figma
  -- Copy and paste the URL of the section you want to build from the Figma file (better if you use the Figma app)
  -- Prompt the instruction

- Prompts (adjust as needed)

FIGMA TO WEBSITE

Create this section using HTML, Tailwind classes and (if needed) JavaScript code. Create components as needed and re-use already build components if available.
For styling, use Tailwind or existing classes and dont add classes to the elements that already have base styles set in the global styles (for example, the p elements).
If the section has an SVG, add a comment in the code but don't add it (I will add them manually).
Dont add inline styles or `<style>` tags inside sections or components (if needed, add it to the global styles).
For repeating items (like lists or posts), create a JavaScript variable with an array with all the content and loop over the items.

ASTRO TO WORDPRESS

1 - Plan, dont execute and don't make changes yet.
There is two folders, one with a full Astro site (already compiled, check the dist folder) and another one with a WordPress classic theme.
The task is to migrate the pages and components from the Astro site to the WordPress theme.
If not created, you should create the necessary files (in both templates and components folders).
Already migrated the header and footer.
All the public assets needed are alredy in "public" folder in WordPress.
Replace the JavaScript code that execute in the server with PHP code.

2 - Execute the plan for [page].

WORDPRESS ACF
1 - Plan, dont execute and don't make changes yet.
The task is to replace the hardcoded text in the templates with ACF fields.
At the top of each template there should be a "$all_fields = get_fields();" (like in the homepage and example templates).
The content to replace will be:
H1, H2, H3, H4, H5, A (links) and P (paragraphs) with ACF text
Dont use textarea, Link, Image, WYSIWYG or any other, only use the Text field and Repeater field if needed.
For all the fields, add the default content (in case the field comes empty or is not set in the backend)

2 - Execute the plan for [page].
