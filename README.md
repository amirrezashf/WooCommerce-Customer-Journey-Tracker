# WooCommerce Customer Journey Tracker


Track the pages customers visit before checkout and display each journey on the corresponding WooCommerce order screen.

## Description

WooCommerce Customer Journey Tracker records a visitor's browsing path before an order is created. After checkout, the captured journey is saved and displayed in a dedicated metabox on the WooCommerce order screen.

The plugin works automatically after activation and does not require configuration.

## Features

- Tracks page visits before checkout
- Records page titles, URLs, query parameters, timestamps, and time spent between steps
- Displays the journey directly on WooCommerce order screens
- Supports classic order storage and WooCommerce HPOS
- Supports variable and regular checkout flows
- Limits each journey to 60 recorded steps by default
- Stores tracking data for seven days in the visitor's browser before checkout
- No external API calls or third-party telemetry

## Requirements

- WordPress 6.0+
- PHP 7.4+
=======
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
>>>>>>> 2bea5f3d7819e05fcd92021796f513a63d9645d4
- WooCommerce

## Installation

1. Download the repository as a ZIP file.

2. In WordPress, go to **Plugins → Add New Plugin → Upload Plugin**.
3. Upload the ZIP file and activate the plugin.

## How It Works

The plugin stores the visitor's recent browsing path in the `_cjforwoo` browser cookie. When the visitor places an order, the journey is transferred to a custom WordPress database table and associated with that WooCommerce order.

Open an order in WooCommerce admin to view the **Customer Journey** metabox.

Only journeys collected after activation are available. Existing orders do not receive historical journey data.

## Data Storage and Privacy

The plugin creates the following custom database table:
=======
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
>>>>>>> 2bea5f3d7819e05fcd92021796f513a63d9645d4

```text
{prefix}cjforwoo
```


Stored information may include:

- WooCommerce order ID
- Visited page ID
- Page URL
- URL query parameters
- Page title
- Visit timestamp
- Duration between journey steps
- Whether the first recorded page was external

The `_cjforwoo` browser cookie may remain available for up to seven days. Site owners should disclose this tracking in their privacy and cookie policies where required.
=======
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
>>>>>>> 2bea5f3d7819e05fcd92021796f513a63d9645d4

## Development

The plugin uses:


- WooCommerce order hooks and CRUD objects
- WordPress Database API
- A dedicated custom database table
- A frontend first-party cookie
- Native WordPress and WooCommerce admin interfaces

## Changelog

### 2.1.2

- Updated plugin metadata and project ownership information
- Removed Freemius initialization and telemetry dependency
- Added explicit WooCommerce HPOS compatibility declaration
- Added GitHub-ready documentation and GPL-3.0 license file

### 2.1.1

- Base version used for this maintained fork

## Credits

This project is based on the GPL-licensed **Customer Journey Map for WooCommerce** plugin originally developed by Mini Plugins and its contributors.
=======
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
>>>>>>> 2bea5f3d7819e05fcd92021796f513a63d9645d4

## License

GPL-3.0


## Author

Amirreza Shayesteh Far  
[GitHub](https://github.com/amirrezashf) · [Website](https://amirrezaa.ir/)
=======
## Credits

This plugin is based on the GPL-licensed **Customer Journey Map for WooCommerce** project originally developed by Mini Plugins and its contributors.

## Author

**Amirreza Shayesteh Far**

- Website: https://amirrezaa.ir/
- GitHub: https://github.com/amirrezashf
- Repository: https://github.com/amirrezashf/WooCommerce-Customer-Journey-Tracker
>>>>>>> 2bea5f3d7819e05fcd92021796f513a63d9645d4

---

# ردیاب مسیر مشتری ووکامرس


مسیر صفحاتی را که مشتری پیش از ثبت سفارش مشاهده کرده است ثبت می‌کند و آن را در صفحه همان سفارش ووکامرس نمایش می‌دهد.

## توضیحات

افزونه WooCommerce Customer Journey Tracker مسیر بازدید کاربر را پیش از checkout ثبت می‌کند. پس از ایجاد سفارش، اطلاعات مسیر در پایگاه داده ذخیره شده و داخل یک metabox اختصاصی در صفحه سفارش ووکامرس نمایش داده می‌شود.

افزونه پس از فعال‌سازی به‌صورت خودکار کار می‌کند و تنظیمات اولیه‌ای ندارد.

## ویژگی‌ها

- ثبت صفحات مشاهده‌شده پیش از checkout
- ثبت عنوان صفحه، URL، پارامترهای URL، زمان بازدید و فاصله زمانی بین مراحل
- نمایش مسیر مشتری در صفحه سفارش ووکامرس
- سازگار با ساختار قدیمی سفارش‌ها و WooCommerce HPOS
- محدودیت پیش‌فرض ۶۰ مرحله برای هر مسیر
- نگهداری موقت مسیر در مرورگر تا هفت روز پیش از checkout
- بدون API خارجی و telemetry شخص ثالث

## نیازمندی‌ها

- WordPress 6.0+
- PHP 7.4+
=======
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
>>>>>>> 2bea5f3d7819e05fcd92021796f513a63d9645d4
- WooCommerce

## نصب


1. repository را به‌صورت ZIP دانلود کنید.
2. در وردپرس به مسیر **افزونه‌ها ← افزودن افزونه تازه ← بارگذاری افزونه** بروید.
3. فایل ZIP را بارگذاری و افزونه را فعال کنید.

## نحوه عملکرد

افزونه مسیر بازدید اخیر کاربر را در cookie با نام `_cjforwoo` نگه می‌دارد. هنگام ثبت سفارش، این مسیر به جدول اختصاصی افزونه منتقل شده و به سفارش ووکامرس مرتبط می‌شود.

برای مشاهده مسیر، یکی از سفارش‌ها را در پنل مدیریت ووکامرس باز کنید.

این افزونه فقط مسیرهایی را ثبت می‌کند که پس از فعال‌سازی ایجاد شده‌اند و برای سفارش‌های قدیمی داده تاریخی تولید نمی‌کند.

## ذخیره‌سازی داده و حریم خصوصی

افزونه جدول اختصاصی زیر را ایجاد می‌کند:
=======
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
>>>>>>> 2bea5f3d7819e05fcd92021796f513a63d9645d4

```text
{prefix}cjforwoo
```


اطلاعات ذخیره‌شده ممکن است شامل موارد زیر باشد:

- شناسه سفارش ووکامرس
- شناسه صفحه مشاهده‌شده
- URL صفحه
- پارامترهای URL
- عنوان صفحه
- زمان بازدید
- فاصله زمانی بین مراحل
- خارجی بودن اولین صفحه ثبت‌شده

cookie با نام `_cjforwoo` ممکن است تا هفت روز در مرورگر باقی بماند. مدیر سایت باید در صورت لزوم، این نوع ردیابی را در سیاست حریم خصوصی و cookie سایت اعلام کند.

## توسعه

افزونه از موارد زیر استفاده می‌کند:

- hookها و order objectهای ووکامرس
- WordPress Database API
- جدول اختصاصی پایگاه داده
- cookie فرانت‌اند
- رابط مدیریتی بومی وردپرس و ووکامرس

## تغییرات

### 2.1.2

- اصلاح metadata و مشخصات نگهدارنده پروژه
- حذف Freemius و وابستگی telemetry آن
- اعلام سازگاری با WooCommerce HPOS
- افزودن مستندات GitHub و فایل مجوز GPL-3.0

### 2.1.1

- نسخه پایه استفاده‌شده برای این fork

## اعتبارها

این پروژه بر پایه افزونه GPL با نام **Customer Journey Map for WooCommerce** توسعه داده شده که در ابتدا توسط Mini Plugins و مشارکت‌کنندگان آن منتشر شده است.
=======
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
>>>>>>> 2bea5f3d7819e05fcd92021796f513a63d9645d4

## مجوز

GPL-3.0


## نویسنده

Amirreza Shayesteh Far  
[GitHub](https://github.com/amirrezashf) · [وب‌سایت](https://amirrezaa.ir/)
=======
## اعتبار

این افزونه بر پایه پروژه GPL با نام **Customer Journey Map for WooCommerce** توسعه داده شده است که نسخه اصلی آن توسط Mini Plugins و مشارکت‌کنندگان آن ایجاد شده بود.

## نویسنده

**Amirreza Shayesteh Far**

- وب‌سایت: https://amirrezaa.ir/
- GitHub: https://github.com/amirrezashf
- Repository: https://github.com/amirrezashf/WooCommerce-Customer-Journey-Tracker
>>>>>>> 2bea5f3d7819e05fcd92021796f513a63d9645d4
