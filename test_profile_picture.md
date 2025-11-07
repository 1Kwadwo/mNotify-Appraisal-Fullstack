# Profile Picture Upload Test

## Test Steps

1. **Login to the application**
   - Use your credentials
   - You should see your name and avatar in the top right

2. **Open Profile Sidebar**
   - Click the profile button (top right corner)
   - Profile sidebar should slide in from the right

3. **Enter Edit Mode**
   - Click the edit icon (pencil) in the profile header
   - Form fields should become editable

4. **Upload Profile Picture**
   - Click the camera icon on the profile picture
   - Select an image file (JPG, PNG, etc., max 2MB)
   - You should see "Uploading..." indicator
   - Preview should show immediately after upload

5. **Save Changes**
   - Click "Save Changes" button
   - Button should show "Saving..." with spinner
   - Success message should appear: "Profile updated successfully!"
   - **Page should automatically reload**

6. **Verify Picture Display**
   - After page reload, check the **navigation bar** (top right)
   - Your profile picture should now show instead of the letter avatar
   - Open the profile sidebar again
   - Your picture should be visible in the sidebar header

## Expected Results

### Before Upload
- Navigation bar shows: Circle with your initial (e.g., "E" for Eunice)
- Profile sidebar shows: Same circle with initial

### After Upload
- Navigation bar shows: Your uploaded profile picture
- Profile sidebar shows: Your uploaded profile picture
- Picture persists after closing and reopening sidebar
- Picture persists after logging out and back in

## Troubleshooting

### Picture doesn't show after upload
1. Check browser console for errors (F12)
2. Verify the file was uploaded:
   ```bash
   ls -la storage/app/public/profile-pictures/
   ```
3. Check database:
   ```bash
   php artisan tinker
   ```
   ```php
   $user = \App\Models\User::where('email', 'your@email.com')->first();
   echo $user->profile_picture;
   ```

### Picture shows in sidebar but not in navigation
- This should not happen with the fix
- If it does, try clearing browser cache (Ctrl+Shift+R)
- Check if page actually reloaded after save

### Upload fails
- Check file size (must be under 2MB)
- Check file format (must be an image)
- Check storage permissions:
  ```bash
  chmod -R 775 storage/app/public/profile-pictures
  ```

## Test Data

### Valid Test Images
- Small JPG (< 500KB) ✓
- PNG with transparency (< 1MB) ✓
- Large JPG (< 2MB) ✓

### Invalid Test Cases
- File > 2MB ✗ (should show error)
- PDF file ✗ (should show error)
- Text file ✗ (should show error)

## Success Criteria

- [x] Picture uploads successfully
- [x] Loading indicators show during upload and save
- [x] Success message displays
- [x] Page reloads automatically
- [x] Picture shows in navigation bar after reload
- [x] Picture shows in profile sidebar
- [x] Picture persists across sessions
- [x] No console errors

## Notes

- The page reload is intentional to refresh the navigation bar
- The reload happens only after successful save
- If save fails, no reload occurs
- Old profile pictures are automatically deleted when uploading new ones
