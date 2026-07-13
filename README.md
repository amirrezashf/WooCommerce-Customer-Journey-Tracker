# WooCommerce Customer Journey Tracker

Track the pages customers visit before checkout and display the complete journey on the corresponding WooCommerce order screen.

## Description

WooCommerce Customer Journey Tracker records the pages a customer visits before placing an order.

After checkout, the collected journey is attached to the WooCommerce order and displayed in a dedicated section inside the order edit screen.

The recorded journey may include:

- Visited pages
- Page titles
- Visit order
- Time spent between steps
- Referrer information
- URL query parameters
- Visit date and time

The plugin supports both legacy WooCommerce order storage and High-Performance Order Storage.

## Features

- Tracks customer navigation before checkout
- Records up to 60 journey steps
- Saves journey data when an order is created
- Displays the journey on WooCommerce order screens
- Shows page titles and visited URLs
- Shows visit date and time
- Shows time spent between steps
- Records the initial external referrer
- Stores URL query parameters
- Supports WooCommerce HPOS
- Uses a dedicated database table
- Includes translation files
- Does not require an external analytics service

## Requirements

- PHP 7.4 or later
- WordPress 6.0 or later
- WooCommerce

## Installation

1. Download the repository as a ZIP file.
2. Open **Plugins → Add New Plugin → Upload Plugin** in WordPress.
3. Select the downloaded ZIP file.
4. Install and activate the plugin.

## Usage

After activation, the plugin starts tracking customer journeys automatically.

When a customer places an order:

1. The browsing journey is processed.
2. The journey records are associated with the new order.
3. A customer journey section appears on the WooCommerce order edit screen.
4. Store administrators can review the steps taken before checkout.

No additional configuration is required.

## How It Works

The frontend script stores recent journey steps in a browser cookie.

Default behavior:

- Maximum recorded steps: `60`
- Cookie lifetime: `7 days`

When WooCommerce creates a new order, the plugin reads the journey cookie, validates and sanitizes its contents, stores the journey records in the database, and removes the cookie.

## Data Storage

The plugin creates the following custom database table during activation:

```text
{prefix}cjforwoo
```

The table stores:

- Order ID
- Post or page ID
- Visited URL
- URL parameters
- External referrer status
- Page title
- Time spent between steps
- Journey step number
- Visit date and time

The plugin also uses the following browser cookie:

```text
_cjforwoo
```

## Privacy

This plugin stores customer browsing journey information before checkout.

Depending on your website, jurisdiction, privacy policy, and cookie consent requirements, you may need to disclose this tracking or request consent before setting the journey cookie.

The plugin does not send journey data to external analytics services.

## WooCommerce HPOS

WooCommerce Customer Journey Tracker declares compatibility with WooCommerce High-Performance Order Storage.

The customer journey display supports:

- Legacy `shop_order` screens
- HPOS `wc-orders` screens

## Development

The plugin uses:

- WordPress Plugin API
- WooCommerce order hooks
- WooCommerce CRUD objects
- WordPress Database API
- Custom activation table
- Browser cookies
- Native JavaScript
- Composer autoloading
- Sanitized database input
- Escaped admin output

## Main Hooks

- `before_woocommerce_init`
- `plugins_loaded`
- `woocommerce_new_order`
- `wp_head`
- `admin_enqueue_scripts`
- `add_meta_boxes`
- `customer_journey_for_woocommerce_loaded`
- `customer_journey_for_woocommerce_pre_insert_to_db`
- `customer_journey_for_woocommerce_post_insert_to_db`

## File Structure

```text
customer-journey/
├── assets/
├── languages/
├── src/
│   ├── Backend.php
│   ├── Frontend.php
│   └── Plugin.php
├── templates/
├── vendor/
├── composer.json
├── customer-journey.php
├── LICENSE
├── README.md
└── readme.txt
```

## License

GPL-3.0

## Credits

This plugin is based on the GPL-licensed **Customer Journey Map for WooCommerce** project originally developed by Mini Plugins and its contributors.

## Author

**Amirreza Shayesteh Far**

- Website: https://amirrezaa.ir/
- GitHub: https://github.com/amirrezashf
- Repository: https://github.com/amirrezashf/WooCommerce-Customer-Journey-Tracker

---

# ردیاب مسیر مشتری ووکامرس

ثبت صفحاتی که مشتری پیش از checkout مشاهده کرده و نمایش مسیر کامل او در صفحه سفارش ووکامرس.

## توضیحات

افزونه WooCommerce Customer Journey Tracker مسیر حرکت مشتری در سایت را پیش از ثبت سفارش ذخیره می‌کند.

پس از checkout، اطلاعات جمع‌آوری‌شده به سفارش ووکامرس متصل می‌شود و در بخش اختصاصی صفحه ویرایش سفارش نمایش داده می‌شود.

اطلاعات ثبت‌شده می‌تواند شامل موارد زیر باشد:

- صفحات مشاهده‌شده
- عنوان صفحات
- ترتیب بازدید
- زمان سپری‌شده بین مراحل
- اطلاعات referrer
- پارامترهای URL
- تاریخ و ساعت بازدید

این افزونه از سیستم قدیمی ذخیره سفارش ووکامرس و WooCommerce HPOS پشتیبانی می‌کند.

## ویژگی‌ها

- ثبت مسیر حرکت مشتری پیش از checkout
- ثبت حداکثر ۶۰ مرحله
- ذخیره مسیر هنگام ایجاد سفارش
- نمایش مسیر در صفحه سفارش ووکامرس
- نمایش عنوان صفحات و URLهای بازدیدشده
- نمایش تاریخ و ساعت بازدید
- نمایش زمان سپری‌شده بین مراحل
- ثبت referrer اولیه خارجی
- ذخیره پارامترهای URL
- سازگار با WooCommerce HPOS
- استفاده از جدول اختصاصی دیتابیس
- دارای فایل‌های ترجمه
- بدون نیاز به سرویس analytics خارجی

## نیازمندی‌ها

- PHP 7.4 یا جدیدتر
- WordPress 6.0 یا جدیدتر
- WooCommerce

## نصب

1. repository را به‌صورت فایل ZIP دانلود کنید.
2. در وردپرس وارد **افزونه‌ها ← افزودن افزونه تازه ← بارگذاری افزونه** شوید.
3. فایل ZIP دانلودشده را انتخاب کنید.
4. افزونه را نصب و فعال کنید.

## نحوه استفاده

پس از فعال‌سازی، افزونه به‌صورت خودکار مسیر مشتری را ثبت می‌کند.

هنگامی که مشتری سفارشی ثبت می‌کند:

1. مسیر مرور ذخیره‌شده پردازش می‌شود.
2. اطلاعات مسیر به سفارش جدید متصل می‌شود.
3. بخش مسیر مشتری در صفحه ویرایش سفارش نمایش داده می‌شود.
4. مدیر فروشگاه می‌تواند مراحل طی‌شده پیش از checkout را مشاهده کند.

نیازی به تنظیمات جداگانه نیست.

## نحوه عملکرد

اسکریپت frontend مراحل اخیر مسیر مشتری را در یک cookie مرورگر نگه می‌دارد.

رفتار پیش‌فرض:

- حداکثر مراحل ثبت‌شده: `۶۰`
- عمر cookie: `۷ روز`

هنگام ایجاد سفارش جدید، افزونه اطلاعات cookie را می‌خواند، اعتبارسنجی و sanitize می‌کند، رکوردهای مسیر را در دیتابیس ذخیره می‌کند و سپس cookie را حذف می‌کند.

## ذخیره‌سازی داده

افزونه هنگام فعال‌سازی جدول اختصاصی زیر را ایجاد می‌کند:

```text
{prefix}cjforwoo
```

این جدول اطلاعات زیر را ذخیره می‌کند:

- شناسه سفارش
- شناسه نوشته یا صفحه
- URL بازدیدشده
- پارامترهای URL
- وضعیت referrer خارجی
- عنوان صفحه
- زمان سپری‌شده بین مراحل
- شماره مرحله
- تاریخ و ساعت بازدید

افزونه همچنین از cookie زیر استفاده می‌کند:

```text
_cjforwoo
```

## حریم خصوصی

این افزونه اطلاعات مسیر مرور مشتری را پیش از checkout ذخیره می‌کند.

بسته به قوانین محل فعالیت، سیاست حریم خصوصی سایت و الزامات رضایت cookie، ممکن است لازم باشد این tracking را به کاربران اطلاع دهید یا پیش از ثبت cookie رضایت دریافت کنید.

اطلاعات مسیر برای سرویس‌های analytics خارجی ارسال نمی‌شود.

## سازگاری با HPOS

افزونه WooCommerce Customer Journey Tracker سازگاری خود را با WooCommerce High-Performance Order Storage اعلام می‌کند.

نمایش مسیر مشتری در هر دو محیط زیر پشتیبانی می‌شود:

- صفحه سفارش قدیمی `shop_order`
- صفحه سفارش HPOS با شناسه `wc-orders`

## توسعه

این افزونه از موارد زیر استفاده می‌کند:

- WordPress Plugin API
- Hookهای سفارش ووکامرس
- WooCommerce CRUD objects
- WordPress Database API
- جدول اختصاصی هنگام فعال‌سازی
- Browser cookies
- Native JavaScript
- Composer autoloading
- ورودی‌های sanitize شده
- خروجی‌های escape شده در admin

## هوک‌های اصلی

- `before_woocommerce_init`
- `plugins_loaded`
- `woocommerce_new_order`
- `wp_head`
- `admin_enqueue_scripts`
- `add_meta_boxes`
- `customer_journey_for_woocommerce_loaded`
- `customer_journey_for_woocommerce_pre_insert_to_db`
- `customer_journey_for_woocommerce_post_insert_to_db`

## ساختار فایل‌ها

```text
customer-journey/
├── assets/
├── languages/
├── src/
│   ├── Backend.php
│   ├── Frontend.php
│   └── Plugin.php
├── templates/
├── vendor/
├── composer.json
├── customer-journey.php
├── LICENSE
├── README.md
└── readme.txt
```

## مجوز

GPL-3.0

## اعتبار

این افزونه بر پایه پروژه GPL با نام **Customer Journey Map for WooCommerce** توسعه داده شده است که نسخه اصلی آن توسط Mini Plugins و مشارکت‌کنندگان آن ایجاد شده بود.

## نویسنده

**Amirreza Shayesteh Far**

- وب‌سایت: https://amirrezaa.ir/
- GitHub: https://github.com/amirrezashf
- Repository: https://github.com/amirrezashf/WooCommerce-Customer-Journey-Tracker
