# WordPress WhatsApp Live Chat Popup

A lightweight, customizable WordPress PHP snippet that adds a floating WhatsApp support button with a lead capture popup.

Visitors can enter their Name, Email, Order ID (optional), and Message before being redirected to WhatsApp with the information automatically pre-filled.

**Looking for a complete WordPress plugin with advanced WhatsApp chat features?** Check out [TechnicalHimanshu ChatConnect](https://wordpress.org/plugins/technicalhimanshu-chatconnect/), our feature-rich WordPress plugin.

---

## ✨ Features

- Floating WhatsApp chat button
- Responsive popup design
- Collect visitor details before starting a conversation
- Optional Order ID field
- Automatically includes the current page URL
- Mobile-friendly interface
- Lightweight PHP implementation
- No external API required
- Easy to customize
- No additional plugin required

---

## 🚀 Installation

You can add this snippet to your WordPress website using either of the following methods.

### Option 1: Using functions.php

1. Open your active WordPress theme's `functions.php` file.
2. Copy the contents of:

   ```text
   code/whatsapp-live-chat-popup.php
   ```

3. Paste the code into your theme's `functions.php` file.
4. Save the changes.
5. Visit your website and test the WhatsApp chat button.

**Tip:** Use a child theme to avoid losing your customizations when updating your theme.

### Option 2: Using WPCode

1. Install and activate the WPCode plugin.
2. Navigate to Code Snippets → Add Snippet.
3. Create a new PHP snippet.
4. Copy and paste the code from `code/whatsapp-live-chat-popup.php`.
5. Save and activate the snippet.
6. Visit your website to test the popup.

---

## ⚙️ Configuration

### Change Your WhatsApp Number

Open the PHP snippet and locate:

```php
$whatsapp_number = '911234567890';
```

Replace it with your WhatsApp number.

Use the international format without `+`, spaces, or special characters.

**Example:**

```text
919876543210
```

Save the file after making your changes.

---

## 📸 Screenshots

### WhatsApp Popup Preview

![WhatsApp Popup Preview](images/screenshot.png)

### Floating Button Position

![WhatsApp Button Position](images/screenshot1.png)

---

## 🚀 Need More Advanced Features?

This repository provides a simple PHP snippet for adding a floating WhatsApp lead capture popup to your WordPress website.

If you need more customization, automation, and advanced chat functionality, we recommend our official WordPress plugin:

### [TechnicalHimanshu ChatConnect](https://wordpress.org/plugins/technicalhimanshu-chatconnect/)

A lightweight and feature-rich WhatsApp chat plugin developed by Technical Himanshu.

**Advanced features include:**

- Customizable floating WhatsApp chat button and popup
- Smart WhatsApp message builder with dynamic placeholders
- Automatic removal of empty fields from generated messages
- Automated welcome messages
- Configurable welcome message delay and display frequency
- Business hours with online/offline status
- Timezone-aware availability and overnight business hours
- Custom chat button icons
- Separate mobile and desktop customization
- Left or right floating button positioning
- Page-level display controls for homepage, posts, pages, and products
- Customizable form fields and message templates
- Keyboard accessibility and popup interaction controls
- Lightweight performance and CSS isolation
- No WhatsApp API or external service dependency

**Get the complete plugin:**

[![Download TechnicalHimanshu ChatConnect](https://img.shields.io/badge/Download-TechnicalHimanshu%20ChatConnect-21759B?logo=wordpress&logoColor=white)](https://wordpress.org/plugins/technicalhimanshu-chatconnect/)

[View Plugin Details on WordPress.org](https://wordpress.org/plugins/technicalhimanshu-chatconnect/)

*Note: If you use ChatConnect, deactivate this standalone snippet to avoid displaying duplicate WhatsApp chat buttons.*

---

## ✅ Requirements

- WordPress 6.0+
- jQuery

---

## 📄 License

Released under the MIT License.

Feel free to use, modify, and share this project according to the license terms.

---

## 👨‍💻 Author

**Technical Himanshu**

Website: https://technicalhimanshu.in

GitHub: https://github.com/himanshuksah

WordPress Plugins: https://profiles.wordpress.org/technicalhimanshu/

Featured Plugin: [TechnicalHimanshu ChatConnect](https://wordpress.org/plugins/technicalhimanshu-chatconnect/)

---

⭐ If you find this project useful, consider giving it a star on GitHub.

If you need a more advanced WhatsApp chat experience for WordPress, try TechnicalHimanshu ChatConnect.
