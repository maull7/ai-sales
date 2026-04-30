Create a Sales Page creation form.

Fields:
- Product Name (text)
- Target Audience (text)
- Price (number)
- Description (textarea)
- Features (dynamic input list, user can add/remove fields)
- Call To Action (text)
- Style Template (dropdown: minimalist, bold, corporate)

Requirements:
- Use Alpine.js for dynamic feature input
- Validate all fields
- Save to database table: sales_pages

Columns:
- id
- user_id
- product_name
- input_json
- style_template
- created_at

UI:
- Split layout:
  LEFT: form
  RIGHT: preview placeholder

Use Tailwind (dark + red theme)