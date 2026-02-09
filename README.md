# Woven & Wild: Lightweight FAQ Accordion & SEO Plugin

Woven & Wild is a high-end DTC brand specializing in handcrafted paracord pet gear. This plugin provides a dedicated system to manage product specifications and pet-care guides through a clean, shortcode-driven accordion system designed to replace cluttered, text-heavy pages.

## Features
- **Shortcode Architecture**: Flexible [faq_wrapper] and [faq_item] system.
- **Accessibility & UX**: Fully keyboard-navigable with appropriate ARIA roles and smooth transitions.
- **Performance First**: Built with vanilla JavaScript and optimized CSS; no jQuery dependency.
- **SEO Integration**: Automatically generates and injects valid FAQPage JSON-LD Schema into the page head.
- **Visual Customization**: Integrated settings page to adjust primary brand colors and border-radius.
- **Responsive Design**: Mobile-friendly toggles with touch-friendly hit areas.

## Installation Instructions

### 1. Manual Installation via WordPress Dashboard (Recommended)
1. Download the plugin files and compress them into a file named `woven-wild-faq.zip`.
2. Log in to your WordPress Admin Dashboard.
3. Navigate to **Plugins > Add New**.
4. Click the **Upload Plugin** button at the top of the page.
5. Select the `woven-wild-faq.zip` file and click **Install Now**.
6. Once the installation is complete, click **Activate Plugin**.

### 2. Installation via FTP
1. Extract the `woven-wild-faq.zip` file on your local machine.
2. Connect to your web server using an FTP client (e.g., FileZilla).
3. Navigate to the `/wp-content/plugins/` directory.
4. Upload the `woven-wild-faq` folder to that directory.
5. Go to your WordPress Admin Dashboard, navigate to **Plugins**, and click **Activate** under "Woven & Wild: Lightweight FAQ".

## How to Use

### Adding an Accordion
You can drop a list of FAQs into any blog post or product description using the following shortcode structure:

```text
[faq_wrapper]
    [faq_item title="Is the paracord waterproof?"]
        Yes! Our handcrafted paracord is mildew resistant and dries quickly, making it perfect for outdoor adventures.
    [/faq_item]
    
    [faq_item title="How do I clean my gear?"]
        We recommend hand washing with mild soap and warm water. Hang to dry.
    [/faq_item]
[/faq_wrapper]
```

### Customizing Styles
1. Navigate to **Settings > W&W FAQ Settings** in your WordPress sidebar.
2. Select your **rimary Brand Color**.
3. Adjust the **Border Radius** to match your site's aesthetic.
4. Click **Save Changes**.

## Developer Information
- **Coding Standards**: Adheres to WordPress coding standards and modularity.
- **Schema Validation**: Verify the generated JSON-LD by using the Google Rich Results Test tool or checking the browser console.
