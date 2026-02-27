<?php
return [
    // رسائل الإشعارات
 'notify_booking_approved' => 'تمت الموافقة على طلب حجزك للشقة رقم :id بنجاح.',
    'notify_update_approved'  => 'تم قبول التعديلات الجديدة على حجزك للشقة رقم :id.',
    'notify_booking_rejected' => 'نعتذر، تم رفض طلب الحجز للشقة رقم :id.',
    'notify_update_rejected'  => 'نعتذر، تم رفض طلب التعديل للشقة رقم :id.',
    'notify_update_pending'   => 'طلب التعديل للشقة رقم :id قيد الانتظار حالياً.',
    'notify_cancelled'        => 'تم إلغاء حجزك للشقة رقم :id.',

    // رسائل AdminController
    'user_approved'      => 'تمت الموافقة على المستخدم بنجاح.',
    'user_rejected'      => 'تم رفض المستخدم بنجاح.',
    'user_deleted'       => 'تم حذف المستخدم بنجاح.',
    'apartment_approved' => 'تمت الموافقة على الشقة بنجاح.',
    'apartment_rejected' => 'تم رفض الشقة بنجاح.',
    'notify_user_welcome' => 'أهلاً بك في تطبيقنا! :) , تمت الموافقة على حسابك بنجاح، يمكنك الآن البدء باستخدام كافة ميزات التطبيق',
    'notify_apartment_approved' => 'خبر سعيد! تمت الموافقة على طلب إضافة شقتك ذات الرقم :id.',

    // رسائل ApartmentController
    'apartment_not_available' => 'هذه الشقة غير متاحة حالياً.',
    'apartment_submitted'     => 'تم إرسال بيانات شقتك بنجاح، وهي بانتظار موافقة المسؤول.',
    'rate_only_booked'        => 'يمكنك تقييم الشقق التي قمت بحجزها مسبقاً فقط.',
    'already_rated'           => 'لقد قمت بتقييم هذه الشقة مسبقاً.',
    'rating_success'          => 'تم إرسال تقييمك بنجاح.',

    // رسائل AuthController
    'register_success'   => 'تم التسجيل بنجاح. حسابك بانتظار موافقة المسؤول.',
    'register_failed'    => 'فشل التسجيل، يرجى المحاولة لاحقاً.',
    'invalid_credentials'=> 'بيانات الدخول غير صحيحة.',
    'account_not_ready'  => 'حسابك غير مفعل بعد. الحالة الحالية: ',
    'logout_success'     => 'تم تسجيل الخروج بنجاح.',

    // رسائل BookingController المتقدمة
    'booking_placed'        => 'تم تقديم طلب الحجز بنجاح لمدة :nights ليالٍ. الإجمالي: :price. بانتظار موافقة المالك.',
    'booking_conflict'      => 'الشقة محجوزة بالكامل بالفعل في التواريخ المختارة.',
    'one_night_min'         => 'يجب أن تكون فترة الحجز ليلة واحدة على الأقل.',
    'invalid_price'         => 'حساب السعر غير صحيح. تحقق من سعر الشقة لليلة الواحدة.',
    'unauthorized_action'   => 'إجراء غير مصرح به.',
    'cannot_cancel'         => 'لا يمكن إلغاء حجز حالته :status.',
    'cancel_success'        => 'تم إلغاء الحجز بنجاح.',
    'action_not_allowed'    => 'هذا الإجراء غير مسموح به.',
    'update_request_sent'   => 'تم إرسال طلب التحديث. بانتظار موافقة المالك.',
    'update_conflict'       => 'التواريخ المطلوبة تتعارض مع حجز معتمد آخر.',

    // رسائل OwnerController
    'not_apartment_owner'   => 'إجراء غير مصرح به. أنت لست مالك هذه الشقة.',
    'booking_final_conflict'=> 'لا يمكن الموافقة على الحجز بسبب وجود تعارض مع حجز مؤكد آخر حالياً.',
    'booking_approved'      => 'تمت الموافقة على الحجز بنجاح.',
    'booking_rejected'      => 'تم رفض الحجز بنجاح.',
    'all_bookings_retrieved'=> 'تم جلب جميع الحجوزات لشققك بنجاح.',
    'pending_bookings_retrieved' => 'تم جلب الحجوزات المعلقة بنجاح.',
    'unauthorized_status'   => 'غير مصرح به أو حالة الحجز غير صالحة.',
    'update_approved'       => 'تمت الموافقة على التعديل وتطبيقه.',
    'update_rejected'       => 'تم رفض التعديل. الحجز الأصلي لا يزال فعالاً.',

    // رسائل FavoriteController
    'fav_retrieved'         => 'تم جلب المفضلة بنجاح.',
    'already_in_fav'        => 'هذه الشقة موجودة بالفعل في المفضلة.',
    'added_to_fav'          => 'تمت إضافة الشقة إلى المفضلة بنجاح.',
    'not_in_fav'            => 'هذه الشقة ليست موجودة في المفضلة.',
    'removed_from_fav'      => 'تمت إزالة الشقة من المفضلة بنجاح.',
    ];