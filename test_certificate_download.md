# Certificate Download Functionality Test

## What was implemented:

### 1. Employee Appraisal Form (Already working)
- ✅ Employees can upload certificates in the Training & Development section
- ✅ Uploaded certificates are stored in the database with `certificate_path`
- ✅ Employees can view their uploaded certificates with "View Certificate" link

### 2. Manager Review Form (NEW)
- ✅ Added "Certificate" column to the Training & Development table
- ✅ Managers can now see and download certificates uploaded by employees
- ✅ Shows "View Certificate" button when certificate exists
- ✅ Shows "No certificate" when no certificate is uploaded

### 3. HR Review Form (NEW)
- ✅ Added "Certificate" column to the Training & Development table  
- ✅ HR can now see and download certificates uploaded by employees
- ✅ Shows "View Certificate" button when certificate exists
- ✅ Shows "No certificate" when no certificate is uploaded

## How it works:

1. **Employee uploads certificate**: In the appraisal form, employees can upload certificates for each training need
2. **Certificate is stored**: File is saved to storage and path is stored in `training_needs.certificate_path`
3. **Manager reviews**: When manager reviews the appraisal, they can see and download the certificate
4. **HR reviews**: When HR does final review, they can also see and download the certificate

## Certificate Download Flow:

```
Employee uploads → Storage saves file → Database stores path → Manager/HR can download
```

## Files Modified:

1. `resources/views/livewire/manager-review-form.blade.php`
   - Added Certificate column header
   - Added certificate download link in table rows

2. `resources/views/livewire/h-r-review-form.blade.php`
   - Added Certificate column header  
   - Added certificate download link in table rows

## Testing:

To test this functionality:

1. Login as an employee
2. Fill out an appraisal form
3. In Training & Development section, upload a certificate file
4. Submit the appraisal
5. Login as a manager
6. Review the appraisal - you should see the "View Certificate" button
7. Click the button to download/view the certificate
8. Approve and send to HR
9. Login as HR
10. Review the appraisal - you should also see the "View Certificate" button
11. Click to download/view the certificate

The certificate links open in a new tab and use Laravel's Storage::url() method to generate the proper download URL.