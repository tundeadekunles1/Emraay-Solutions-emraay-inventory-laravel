# RBAC (Role-Based Access Control) Documentation

## 🎯 **What is RBAC?**

RBAC is a security system that controls what users can do in your application based on their assigned **roles**. Think of it like a job hierarchy where different positions have different levels of access.

## 🏗️ **How RBAC Works in Simple Terms**

### **The 3-Layer System:**
1. **Users** ← People who log into the system
2. **Roles** ← Job titles or positions (like "Manager", "Cashier")
3. **Permissions** ← Specific actions they can perform (like "view products", "edit customers")

### **Real-World Example:**
- **John** (User) has the role of **Manager** (Role)
- **Manager** role has permission to **"edit customers"** (Permission)
- Therefore, **John can edit customers**

## 🔐 **Your RBAC System Structure**

### **Roles Available:**
1. **Super Admin** - Can do everything
2. **Admin** - Can manage most things
3. **Manager** - Can view reports and manage inventory
4. **Cashier** - Can process sales and view products
5. **Viewer** - Can only view information (read-only)

### **Permission Categories:**
- **Dashboard** - View dashboard and statistics
- **Products** - Manage inventory items
- **Customers** - Manage customer database
- **Sales** - Process transactions and view sales
- **Invoices** - Create and manage invoices
- **Reports** - View analytics and reports
- **Users** - Manage user accounts
- **Roles** - Manage roles and permissions

## 📋 **How to Use RBAC**

### **1. Assigning Roles to Users:**
```php
// In your code, you can check permissions like this:
if (auth()->user()->hasPermission('edit_products')) {
    // User can edit products
    echo "Edit button";
}
```

### **2. Checking User Roles:**
```php
// Check if user has a specific role
if (auth()->user()->hasRole('Manager')) {
    // User is a manager
    echo "Manager features";
}
```

### **3. Protecting Routes:**
```php
// In routes/web.php
Route::middleware(['auth', 'role:Manager'])->group(function () {
    Route::get('/reports', [ReportController::class, 'index']);
});
```

## 🚀 **Testing Your RBAC System**

### **Default Test Users Created:**
1. **superadmin@inventorypro.com** (Super Admin)
   - Password: `password`
   - Can access everything

2. **admin@inventorypro.com** (Admin)
   - Password: `password`
   - Can manage most features

3. **manager@inventorypro.com** (Manager)
   - Password: `password`
   - Can view reports and manage inventory

4. **cashier@inventorypro.com** (Cashier)
   - Password: `password`
   - Can process sales and view products

5. **viewer@inventorypro.com** (Viewer)
   - Password: `password`
   - Read-only access

## 🔍 **How to Test Different Permission Levels**

### **Step 1: Login as Different Users**
- Go to `/login`
- Use different email/password combinations
- Notice how the navigation changes

### **Step 2: Try Different Actions**
- **As Cashier**: Try to access `/users` (should be blocked)
- **As Manager**: Try to access `/reports` (should work)
- **As Super Admin**: Try to access everything (should all work)

### **Step 3: Check Navigation Changes**
- Different roles see different menu items
- Some buttons are hidden based on permissions
- Error messages appear for unauthorized access

## 🛠️ **Adding New Permissions**

### **1. Create New Permission:**
```php
// In database/seeders/PermissionSeeder.php
Permission::create([
    'name' => 'export_data',
    'display_name' => 'Export Data',
    'description' => 'Can export data to Excel/PDF'
]);
```

### **2. Assign to Roles:**
```php
// In database/seeders/RoleSeeder.php
$managerRole = Role::where('name', 'manager')->first();
$exportPermission = Permission::where('name', 'export_data')->first();
$managerRole->permissions()->attach($exportPermission);
```

### **3. Use in Controllers:**
```php
// In your controller
if (auth()->user()->hasPermission('export_data')) {
    // Show export button
    return view('export-form');
}
```

## 🔒 **Security Features**

### **Route Protection:**
- All sensitive routes are protected by middleware
- Unauthorized access shows "Access Denied" message
- Users can't bypass permission checks

### **View Protection:**
- Buttons and links are hidden based on permissions
- Forms are protected from unauthorized submission
- Error handling prevents security breaches

### **Database Protection:**
- Permissions are stored securely in database
- Role assignments are validated
- No direct database manipulation possible

## 📱 **Frontend Integration**

### **Blade Templates:**
```blade
@if(auth()->user()->hasPermission('edit_products'))
    <button class="btn btn-primary">Edit Product</button>
@endif
```

### **Alpine.js Integration:**
```javascript
// Hide/show elements based on permissions
x-show="$store.auth.user.permissions.includes('delete_products')"
```

## 🎨 **Customizing RBAC**

### **Adding New Roles:**
1. Create role in `RoleSeeder`
2. Assign permissions to role
3. Create users with new role
4. Test access levels

### **Modifying Permissions:**
1. Update permission in `PermissionSeeder`
2. Re-run seeders: `php artisan db:seed`
3. Test with different users

### **User Role Management:**
- Admins can assign roles to users
- Users can have multiple roles
- Roles can be changed without losing data

## 🚨 **Common RBAC Scenarios**

### **Scenario 1: New Employee**
- Create user account
- Assign appropriate role (e.g., Cashier)
- User automatically gets all Cashier permissions
- No need to set individual permissions

### **Scenario 2: Promotion**
- Change user's role from Cashier to Manager
- User automatically gets Manager permissions
- Previous Cashier permissions are replaced

### **Scenario 3: Temporary Access**
- Assign additional role to user
- User now has permissions from both roles
- Remove temporary role when no longer needed

## 🔧 **Troubleshooting**

### **Permission Not Working?**
1. Check if user has the correct role
2. Verify role has the required permission
3. Clear cache: `php artisan cache:clear`
4. Check middleware configuration

### **User Can't Access Feature?**
1. Verify user is logged in
2. Check user's assigned roles
3. Confirm role has necessary permissions
4. Test with different user account

### **Role Changes Not Taking Effect?**
1. Log out and log back in
2. Clear session: `php artisan session:clear`
3. Check database for role assignments
4. Verify middleware is working

## 📚 **Advanced RBAC Concepts**

### **Permission Inheritance:**
- Higher roles inherit lower role permissions
- Super Admin automatically gets all permissions
- Custom permission hierarchies possible

### **Dynamic Permissions:**
- Permissions can be changed without code changes
- Database-driven permission system
- Easy to add/remove access levels

### **Audit Trail:**
- Track who accessed what
- Log permission changes
- Monitor security events

## 🎯 **Best Practices**

1. **Principle of Least Privilege**: Give users only what they need
2. **Regular Reviews**: Periodically review user permissions
3. **Documentation**: Keep track of role definitions
4. **Testing**: Test permissions with different user accounts
5. **Backup**: Regular backups of permission data

---

## 🚀 **Quick Start Checklist**

- [ ] Login as Super Admin
- [ ] Create test users with different roles
- [ ] Test permission restrictions
- [ ] Verify route protection
- [ ] Check view-level security
- [ ] Test role assignments
- [ ] Verify error handling

---

**Need Help?** Check the Laravel logs or test with different user accounts to understand how permissions work in your specific setup.
