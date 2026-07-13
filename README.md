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

## License

GPL-3.0

## Author

Amirreza Shayesteh Far  
[GitHub](https://github.com/amirrezashf) · [Website](https://amirrezaa.ir/)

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

## مجوز

GPL-3.0

## نویسنده

Amirreza Shayesteh Far  
[GitHub](https://github.com/amirrezashf) · [وب‌سایت](https://amirrezaa.ir/)
