# Project Arch - نظام حجز الفعاليات

نظام ويب لعرض وحجز الفعاليات (Events) مبني باستخدام PHP و MySQL، يتيح للمستخدمين تصفح الفعاليات وحجزها، ويوفر لوحة تحكم للأدمن لإدارة الفعاليات.

## ✨ المميزات

- 🔐 تسجيل الدخول وتسجيل الخروج (Login / Logout)
- 📅 عرض قائمة الفعاليات المتاحة مع التفاصيل
- 🎟️ حجز الفعاليات وإصدار تذكرة/تأكيد الحجز (Confirmation / PrintTicket)
- 👤 لوحة تحكم للأدمن لإضافة، تعديل، وحذف الفعاليات (Add / Edit / Delete Event)
- 📊 إدارة الحجوزات والمستخدمين (Booking / User)

## 🛠️ التقنيات المستخدمة

- **PHP** - منطق التطبيق (Backend)
- **MySQL / MariaDB** - قاعدة البيانات
- **HTML / CSS** - واجهة المستخدم (Frontend)
- **Stored Procedures** - لإدارة عمليات الفعاليات (add_event, update_event, delete_event, get_events)

## 📂 هيكل المشروع

```
project-arch/
├── assets/              # الصور والملفات الثابتة
├── add_event.php        # إضافة فعالية جديدة
├── add_event_api.php    # واجهة برمجية لإضافة فعالية
├── edit_event.php       # تعديل فعالية
├── delete_event.php     # حذف فعالية
├── delete_event_api.php # واجهة برمجية لحذف فعالية
├── update_event.php     # تحديث فعالية
├── update_event_api.php # واجهة برمجية لتحديث فعالية
├── get_events.php       # جلب قائمة الفعاليات
├── get_booking.php      # جلب بيانات الحجوزات
├── booking_process.php  # معالجة عملية الحجز
├── login-new.php        # صفحة تسجيل الدخول
├── login-api.php        # واجهة برمجية لتسجيل الدخول
├── login_process.php    # معالجة تسجيل الدخول
├── logout.php           # تسجيل الخروج
├── confirmation.php     # تأكيد الحجز
├── details.php          # تفاصيل الفعالية
├── PrintTicket.php      # طباعة التذكرة
├── Events.php           # عرض الفعاليات
├── Booking.php          # صفحة الحجز
├── Admin.php            # لوحة تحكم الأدمن
├── User.php             # صفحة المستخدم
├── style.css            # التنسيقات
├── index.html           # الصفحة الرئيسية
├── event_system.sql     # ملف قاعدة البيانات
├── db.example.php       # مثال لإعدادات الاتصال بقاعدة البيانات
└── .gitignore
```

## ⚙️ طريقة التشغيل

1. حمّلي المشروع وشغلي بيئة خادم محلي مثل **XAMPP** أو **WAMP**
2. افتحي **phpMyAdmin** وأنشئي قاعدة بيانات جديدة باسم `event_system`
3. استوردي ملف `event_system.sql` إلى القاعدة الجديدة
4. انسخي ملف `db.example.php` وسميه `db.php`، ثم عدّلي بيانات الاتصال (اسم المستخدم، كلمة المرور) حسب إعدادات جهازك
5. ضعي مجلد المشروع داخل مجلد `htdocs` (في XAMPP)
6. شغلي الخادم وافتحي المشروع من المتصفح عبر:
   ```
   http://localhost/project-arch/
   ```

## 📝 ملاحظة

بيانات المستخدمين الموجودة في `event_system.sql` هي بيانات وهمية للتجربة فقط، ولا تمثل مستخدمين حقيقيين.

## 👩‍💻 فريق العمل

مشروع تعليمي تم تنفيذه بالتعاون مع زميلتي fai - project-arch
