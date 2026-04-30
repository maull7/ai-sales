Create a Laravel Service class: AiSalesPageService

Function:
generateSalesPage(array $input)

Use external AI API (OCreate a Laravel Service class: AiSalesPageService

Function:
generateSalesPage(array $input)

Use external AI API (OpenAI or Gemini).

Prompt format:
"Convert the following product data into a high-converting sales page in JSON format with structure:
- headline
- subheadline
- benefits (array)
- features (array)
- price
- CTA
- testimonial (fake but realistic)

Return ONLY valid JSON."

Ensure:
- Response is parsed safely
- Handle API errors
- Timeout handling

Save result into:
sales_pages.content_json

Make the service reusable.penAI or Gemini).

Prompt format:
"Convert the following product data into a high-converting sales page in JSON format with structure:
- headline
- subheadline
- benefits (array)
- features (array)
- price
- CTA
- testimonial (fake but realistic)

Return ONLY valid JSON."

Ensure:
- Response is parsed safely
- Handle API errors
- Timeout handling

Save result into:
sales_pages.content_json

Make the service reusable.