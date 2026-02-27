<?php
return [
    // Notification Messages
 'notify_booking_approved' => 'Your booking request for apartment :id has been approved.',
    'notify_update_approved'  => 'New updates for your booking of apartment :id have been accepted.',
    'notify_booking_rejected' => 'Sorry, your booking request for apartment :id was rejected.',
    'notify_update_rejected'  => 'Sorry, your request to update apartment :id was rejected.',
    'notify_update_pending'   => 'Update request for apartment :id is currently pending.',
    'notify_cancelled'        => 'Your booking for apartment :id has been cancelled.',

    // AdminController Messages
    'user_approved'      => 'User approved successfully.',
    'user_rejected'      => 'User rejected successfully.',
    'user_deleted'       => 'User deleted successfully.',
    'apartment_approved' => 'Apartment approved successfully.',
    'apartment_rejected' => 'Apartment rejected successfully.',
    'notify_user_welcome' => 'Welcome to our app! :), Your account has been approved successfully, you can now start using all the features of the app.',
    'notify_apartment_approved' => 'Great news! Your request to add apartment ID: :id has been approved.',

    // ApartmentController Messages
    'apartment_not_available' => 'Apartment not available.',
    'apartment_submitted'     => 'Your apartment has been submitted. It is now waiting for Admin approval.',
    'rate_only_booked'        => 'You can only rate apartments you have booked before.',
    'already_rated'           => 'You have already rated this apartment.',
    'rating_success'          => 'Rating submitted successfully.',

    // AuthController Messages
    'register_success'   => 'Registered. Your account is pending admin approval.',
    'register_failed'    => 'Register failed.',
    'invalid_credentials'=> 'Invalid credentials.',
    'account_not_ready'  => 'Account not approved. Current status: ',
    'logout_success'     => 'Logged out successfully.',

    // BookingController Advanced Messages
    'booking_placed'        => 'Booking request placed successfully for :nights nights. Total: :price. Waiting for owner approval.',
    'booking_conflict'      => 'The apartment is already fully booked for the selected dates.',
    'one_night_min'         => 'Booking period must be at least one night.',
    'invalid_price'         => 'Invalid price calculation. Check apartment price per night.',
    'unauthorized_action'   => 'Unauthorized action.',
    'cannot_cancel'         => 'Cannot cancel :status booking.',
    'cancel_success'        => 'Booking cancelled successfully.',
    'action_not_allowed'    => 'Action not allowed.',
    'update_request_sent'   => 'Update request submitted. Waiting for owner approval.',
    'update_conflict'       => 'The requested dates conflict with another approved booking.',

    // OwnerController Messages
    'not_apartment_owner'   => 'Unauthorized action. You are not the owner of this apartment.',
    'booking_final_conflict'=> 'Booking could not be approved due to a conflict with another confirmed booking.',
    'booking_approved'      => 'Booking approved successfully.',
    'booking_rejected'      => 'Booking rejected successfully.',
    'all_bookings_retrieved'=> 'All bookings for your apartments retrieved successfully.',
    'pending_bookings_retrieved' => 'Pending bookings retrieved successfully.',
    'unauthorized_status'   => 'Unauthorized or invalid status.',
    'update_approved'       => 'Update approved and applied.',
    'update_rejected'       => 'Update rejected. Original booking remains active.',

    // FavoriteController Messages
    'fav_retrieved'         => 'Favorites retrieved successfully.',
    'already_in_fav'        => 'Apartment already in favorites.',
    'added_to_fav'          => 'Apartment added to favorites successfully.',
    'not_in_fav'            => 'Apartment not in favorites.',
    'removed_from_fav'      => 'Apartment removed from favorites.',
    ];