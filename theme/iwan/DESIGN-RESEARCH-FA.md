# مبانی پژوهش طراحی ایوان ۳.۱

این یادداشت منابع بیرونی را به تصمیم‌های طراحی قابل نگهداری در قالب تبدیل می‌کند. هدف، کپی‌کردن یک قالب آماده نیست؛ هدف ساخت یک زبان بصری بومی برای Moodle است.

## تصمیم‌های کلیدی

1. **RTL از ابتدا:** از ویژگی‌های منطقی CSS مانند `margin-inline-start`، `padding-inline` و `border-inline-start` استفاده می‌شود. جهت متن‌های ذاتاً چپ‌به‌راست مانند ایمیل، URL، شناسه و کد باید مستقل و قابل خواندن باقی بماند.
2. **تایپوگرافی فارسی:** فونت Vazir موجود در پروژه حفظ شده است؛ ارتفاع خط برای متن فارسی مناسب است و از letter-spacing تزئینی در متن فارسی استفاده نمی‌شود.
3. **توکن‌های طراحی:** رنگ، شعاع گوشه، سایه، سطوح و حالت‌های تعاملی از متغیرهای مشترک استفاده می‌کنند تا صفحات با وجود چیدمان متفاوت، یک محصول واحد باشند.
4. **دو مسیر اصلی LMS:** صفحه‌های یادگیرنده و صفحه‌های عملیات مدیر/مدرس هر دو اولویت دارند؛ فهرست کاربران، ثبت‌نام، دوره، ارزیابی و گزارش به اندازه داشبورد اهمیت دارند.
5. **حفظ رفتار Moodle:** طراحی روی markup و خروجی بومی Moodle انجام می‌شود. فرم‌ها، کنترل‌های دسترسی، ارسال تکلیف، زمان‌سنج آزمون، جدول‌های نمره و گردش‌کارهای هسته بازنویسی یا شبیه‌سازی نمی‌شوند.
6. **دسترس‌پذیری و واکنش‌گرایی:** focus، کنتراست، حرکت کاهش‌یافته، جدول‌های عریض، عرض موبایل و حفظ ترتیب معنایی صفحه باید در آزمون واقعی بررسی شوند.

## منابع بررسی‌شده

- Moodle 5.0 Theme settings: https://docs.moodle.org/500/en/ThemeConfig
- Moodle Output API and renderers: https://docs.moodle.org/dev/Output_API
- Moodle theme creation: https://docs.moodle.org/dev/Creating_a_theme
- Moodle templates: https://docs.moodle.org/dev/Templates
- Kashi Persian RTL design system: https://kashi.sepantapouya.com/en/
- FarsiUI RTL guidelines: https://farsiui.ir/skills/persian-rtl-ui
- FarsiUI craft rules: https://farsiui.ir/skills/ui-craft-rules
- LMS UX workflows: https://www.learnient.com/resources/why-we-designed-the-ux-before-writing-any-code-and-what-we-learned-from-100-l-and-d/
- Moodle 5.0 user profiles: https://docs.moodle.org/500/en/View_profile

## محدوده

این نسخه یک پوستهٔ صفحه‌محور برای صفحات اصلی Moodle 5.0 است. افزونه‌های ثالث، صفحات React/iframe، و صفحه‌هایی که markup مستقل و غیرمعمول تولید می‌کنند، به بررسی جداگانهٔ نسخهٔ همان افزونه نیاز دارند. ظاهر نهایی باید روی نصب واقعی Moodle، با داده و نقش‌های واقعی، در هر دو زبان فارسی و انگلیسی آزموده شود.
