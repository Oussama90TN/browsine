# Seven Heaven Spa - Management System

## 📱 Mobile Spa Operations Management Application

A comprehensive web application designed specifically for **Seven Heaven Mobile Spa** in Qatar to manage all operational aspects of your home delivery spa services with **custom pricing** and **Uber-based transportation**.

---

## 🚀 Quick Start

### Opening the Application

1. **Download** both files: `index.html` and `app.js`
2. Place them in the **same folder** on your computer
3. **Double-click** `index.html` to open in your web browser
4. Works on any device: Desktop, Tablet, or Mobile Phone

### Demo Login Credentials

**Admin Account:**
- Username: `admin`
- Password: `admin123`

**Staff Account:**
- Username: `sara`
- Password: `staff123`

---

## ✨ Key Features

### 👨‍💼 For Admin (Owner/Manager)

#### 1. **Dashboard**
- Real-time overview of today's bookings
- Weekly booking statistics
- Today's revenue tracking
- Active staff count
- Quick view of today's schedule

#### 2. **Booking Management with Custom Pricing**
- Create new bookings with full customer details
- **Enter custom price for each booking** (you set the price per customer)
- Assign multiple staff members to one appointment
- Set customer address with area/zone tracking
- Calculate Uber transit time between appointments
- Track payment status (Paid/Unpaid)
- Record payment method (Cash, Card, Bank Transfer)
- Filter bookings by date, area, staff, or payment status
- Edit or delete existing bookings

#### 3. **Service Menu**
Complete service catalog with **durations only** (no prices shown):
- **Massage Treatment** (15 services)
- **Hands & Feet Care** (12 services)
- **Waxing** (11 services)
- **Facial Sessions** (6 services)
- **Hair Treatment** (3 services)
- **Packages** (Graduation, Birthday, Bridal)
- **Add-Ons** (Flowers, Cake, Balloons, etc.)

**Note:** Service prices are NOT displayed. You enter custom prices for each customer when creating bookings.

#### 4. **Staff Management**
- Add new staff members
- Set staff specializations
- Create login credentials for staff
- View all staff with contact information
- Track active/inactive status

#### 5. **Financial Reports**
- Generate reports for any date range
- View total revenue
- Track paid vs unpaid bookings
- Detailed breakdown by service and staff
- Export-ready format

### 👩‍🔧 For Staff Members

#### 1. **My Schedule with Payment Collection**
- View daily appointments
- **See "Amount to Collect" prominently** (the custom price you set)
- Know if payment is already collected or needs to be collected
- See customer location with Google Maps integration
- Check appointment details (service, duration, Uber time)
- View equipment checklist for each appointment
- Team member information for multi-staff appointments

#### 2. **Equipment Checklist**
Automatic checklist based on service type:
- **Massage:** Massage bed/mat, Towels, Oils, Music player, Aromatherapy
- **Nails:** Nail kit, Polish collection, Towels, Bowl, Sanitizer
- **Waxing:** Wax warmer, Wax strips, Towels, Pre/post wax products, Gloves
- **Facial:** Facial bed, Steamer, Products, Towels, Headband
- **Hair:** Hair products, Towels, Hair dryer, Brushes, Gloves

#### 3. **Task Management**
- Confirm equipment is packed
- Mark appointments as completed
- View customer notes and special instructions

#### 4. **Google Maps Integration**
- One-click navigation to customer address via Uber
- Route planning for daily appointments
- Uber transit time estimates

---

## 🚗 Transportation Model

**Your staff use Uber** to travel to customer locations. The system tracks:
- Estimated Uber transit time between appointments
- Multiple teams can work simultaneously at different locations
- Helps coordinate team schedules with travel considerations

---

## 💰 Pricing Model

**Custom Pricing Per Customer:**
- Service menu shows **durations only** (no standard prices)
- **You** (admin) enter the custom price when creating each booking
- Staff **cannot see** the service menu prices
- Staff **can see** "Amount to Collect" for their appointments
- Perfect for flexible pricing strategies and special customer rates

**Why This Approach?**
- Give different prices to different customers
- Maintain pricing confidentiality from staff
- Staff only need to know what to collect from the customer
- You control all pricing decisions

---

## 🗺️ Service Areas in Qatar

The system includes these areas for booking organization:
- West Bay
- The Pearl
- Al Sadd
- Al Wakra
- Lusail
- Al Rayyan
- Al Dafna
- Other

---

## 💡 How to Use

### Creating a New Booking (Admin Only)

1. Go to **Bookings** tab
2. Click **"New Booking"** button
3. Fill in customer details:
   - Name and phone number
   - Full address
   - Select area/zone
4. Select date and time
5. Choose service from dropdown (shows duration only)
6. **Enter your custom price for this customer**
7. Assign staff member(s) - can select multiple for team appointments
8. Set Uber transit time (default 20 minutes)
9. Mark payment status
10. Add any special notes
11. Click **"Save Booking"**

### Viewing Daily Schedule (Staff)

1. Go to **My Schedule** tab
2. Select date (defaults to today)
3. View all your appointments with:
   - **Amount to Collect** (shown prominently)
   - Customer name and contact
   - Service details
   - Location with map link
   - Uber transit time
   - Team members
4. Click **"View Map"** for Google Maps navigation
5. Click **"Details"** to see full appointment info and equipment checklist

### Completing an Appointment (Staff)

1. Open appointment details
2. Check off equipment items before leaving
3. Click **"Confirm Equipment Checked"**
4. Collect payment if not already paid
5. After service is complete, click **"Mark as Completed"**

### Generating Financial Reports (Admin)

1. Go to **Reports** tab
2. Select start date and end date
3. Click **"Generate Report"**
4. View:
   - Total revenue for period
   - Number of bookings
   - Paid vs unpaid breakdown
   - Detailed booking table

---

## 👥 Multiple Teams Feature

The system supports **multiple teams** working simultaneously:
- Assign 2+ staff members to the same appointment
- Different teams can go to different locations at the same time
- Each staff member sees all their assignments
- Coordinates team schedules with Uber transit times

**Example Scenarios:**
- Team 1: Sara + Fatima → West Bay at 10:00 AM
- Team 2: Aisha alone → The Pearl at 10:30 AM
- Team 3: Sara + Aisha → Al Sadd at 2:00 PM

---

## 🔒 Security Features

- Secure login system
- Role-based access control:
  - **Admin:** Full access, sees all prices, creates bookings, manages staff
  - **Staff:** Limited to their schedule, sees amount to collect, cannot see service menu prices or create bookings
- Password-protected accounts
- Data stored securely in browser

---

## 💾 Data Storage

- All data is stored locally in your browser
- No internet required after first load
- Data persists between sessions
- Includes demo bookings for testing

---

## 📱 Mobile Optimization

- Fully responsive design
- Works perfectly on smartphones
- Touch-friendly interface
- Easy navigation on small screens
- Staff can access from their phones anywhere

---

## 🌐 Browser Compatibility

Works on all modern browsers:
- Google Chrome (Recommended)
- Safari
- Firefox
- Microsoft Edge
- Mobile browsers (iOS & Android)

---

## 🆘 Troubleshooting

**Problem:** Login not working
**Solution:** Ensure you're using the correct username and password. Credentials are case-sensitive.

**Problem:** Data not saving
**Solution:** Make sure your browser allows local storage. Check browser settings.

**Problem:** Can't see bookings
**Solution:** Check the date filter. Clear filters to see all bookings.

**Problem:** Map link not working
**Solution:** Ensure you have internet connection and location services enabled.

**Problem:** Staff can see prices
**Solution:** They can only see "Amount to Collect" for their assignments, not the service menu prices.

---

## 🔄 Next Steps & Customization

### To Add More Staff:
1. Login as admin
2. Go to **Staff** tab
3. Click **"Add Staff"**
4. Fill in details and create login credentials

### To Modify Services:
The service menu is pre-loaded from your PDF. To add or modify services, you'll need to edit the `app.js` file's `servicesData` object.

### To Add More Areas:
Edit the area dropdown options in `index.html` to include additional Qatar locations.

---

## 📞 Support

For technical assistance or customization requests, contact your system developer.

---

## 📝 Version Information

**Version:** 2.0  
**Updated:** November 2025  
**Language:** English  
**Currency:** Qatari Riyal (QAR)  
**New Features:** Custom Pricing, Uber Integration, Enhanced Staff Privacy

---

## 🎯 Features Summary

✅ Customer booking management  
✅ **Custom pricing per booking** (no fixed menu prices)  
✅ Staff scheduling & assignment  
✅ **Uber-based transportation** tracking  
✅ Location tracking with Google Maps  
✅ Equipment checklists  
✅ Payment collection tracking  
✅ **Amount to Collect** prominently shown to staff  
✅ **Multiple simultaneous teams** support  
✅ Financial reporting  
✅ Mobile-friendly design  
✅ Multi-staff assignments  
✅ Service menu with 60+ services  
✅ Area/zone management  
✅ Real-time dashboard  
✅ Role-based permissions with pricing privacy  

---

**Built for Seven Heaven Spa - Qatar's Premier Mobile Spa Service** 🌸
