<?php

use App\Models\Setting;

test('profile photo URL resolves cloud storage paths', function () {
    config()->set('filesystems.disks.s3.key', 'test-key');
    config()->set('filesystems.disks.s3.secret', 'test-secret');
    config()->set('filesystems.disks.s3.bucket', 'image-portfolio');
    config()->set(
        'filesystems.disks.s3.public_url',
        'https://example.supabase.co/storage/v1/object/public/image-portfolio'
    );

    Setting::set(Setting::PROFILE_PHOTO_KEY, 'uploads/profile/avatar.jpg');

    expect(Setting::profilePhotoUrl())
        ->toBe('https://example.supabase.co/storage/v1/object/public/image-portfolio/uploads/profile/avatar.jpg');
});
