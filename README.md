# StudyTrack360 - Smart Study Abroad Planning System

A comprehensive web application built with PHP, MySQL, HTML, CSS, and TailwindCSS to help students plan and manage their study abroad journey.

## 🎯 Features

### Core MVP Features
- **Student Enrollment & MOI Interest Tracking** - Complete registration with study abroad preferences
- **CGPA Progress Tracker** - Visual charts with risk assessment and semester-wise tracking
- **Eligibility Score Generator** - AI-powered assessment of study abroad chances
- **Country-Specific Guidelines** - Detailed requirements, costs, and deadlines
- **MOI Letter Generator** - Automated personalized letters of motivation
- **Scholarship Matcher** - Find scholarships based on profile and target country
- **IELTS Practice Panel** - Interactive quizzes with instant scoring
- **AI Chatbot Support** - FAQ-based guidance with personalized responses

### Additional Features
- **Visa Checklist** - Country-specific visa requirements
- **Rejected Application Tracker** - Log and analyze application failures
- **Email/SMS Notifications** - Reminder system for deadlines
- **Admin Dashboard** - Complete system management interface

## 🚀 Quick Start

### Prerequisites
- XAMPP (Apache + MySQL + PHP)
- PHP 7.4 or higher
- MySQL 5.7 or higher

### Installation

1. **Clone/Download the Project**
   ```bash
   # Place the project in your XAMPP htdocs folder
   # Path: C:\xampp\htdocs\StudyTrack360\
   ```

2. **Create Database**
   - Open XAMPP Control Panel
   - Start Apache and MySQL services
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `studytrack360`

3. **Configure Database**
   - The system will automatically create all tables and sample data
   - Database configuration is in `config/database.php`
   - Default settings: localhost, root, no password

4. **Access the Application**
   - Open your browser and navigate to: `http://localhost/StudyTrack360/`
   - The system will automatically set up the database schema

## 📁 Project Structure

```
StudyTrack360/
├── config/
│   └── database.php          # Database configuration and schema
├── admin/
│   └── dashboard.php         # Admin dashboard
├── index.php                 # Landing page
├── register.php              # Student registration
├── login.php                 # User authentication
├── dashboard.php             # Student dashboard
├── cgpa-tracker.php         # CGPA progress tracking
├── country-guidelines.php    # Country requirements
├── scholarship-matcher.php   # Scholarship finder
├── moi-generator.php         # MOI letter generator
├── ielts-practice.php        # IELTS practice quizzes
├── chatbot.php              # AI chatbot support
├── logout.php               # Session logout
└── README.md                # This file
```

## 🗄️ Database Schema

The system automatically creates the following tables:

- **users** - User accounts and authentication
- **student_profiles** - Student information and preferences
- **cgpa_records** - Academic performance tracking
- **countries** - Country-specific requirements and guidelines
- **scholarships** - Available scholarships and criteria
- **moi_templates** - Letter of motivation templates
- **rejected_applications** - Application rejection tracking
- **ielts_questions** - Practice questions and answers
- **chatbot_faq** - FAQ database for AI responses

## 👥 User Roles

### Student
- Register and create profile
- Track CGPA progress
- Generate eligibility scores
- Access country guidelines
- Find matching scholarships
- Generate MOI letters
- Practice IELTS skills
- Get AI chatbot support

### Admin
- View all student profiles
- Manage country guidelines
- Update scholarship information
- Monitor system statistics
- View rejection logs
- Manage MOI templates

## 🎨 UI/UX Features

- **Responsive Design** - Works on all devices
- **Modern Interface** - Clean, professional design with TailwindCSS
- **Interactive Charts** - Visual CGPA tracking with Chart.js
- **Real-time Updates** - Instant feedback and scoring
- **User-friendly Navigation** - Intuitive menu structure

## 🔧 Technical Details

### Frontend
- HTML5 semantic markup
- TailwindCSS for styling
- Chart.js for data visualization
- Responsive design principles

### Backend
- PHP 7.4+ for server-side logic
- PDO for database operations
- Session-based authentication
- Prepared statements for security

### Database
- MySQL relational database
- Foreign key constraints
- Optimized queries
- Sample data included

## 📱 Sample Data

The system comes pre-loaded with:

- **5 Countries**: Germany, UK, Canada, Australia, USA
- **5 Scholarships**: DAAD, Chevening, Commonwealth, Gates Cambridge, Vanier
- **3 MOI Templates**: Computer Science, Business, Engineering
- **4 IELTS Questions**: Reading, Listening, Writing, Speaking
- **5 FAQ Categories**: Requirements, Scholarships, Costs, Visa, Tips

## 🚀 Getting Started as a Student

1. **Register** - Create your account with study abroad preferences
2. **Complete Profile** - Add your academic information and goals
3. **Track Progress** - Monitor your CGPA and update scores
4. **Explore Options** - View country guidelines and scholarship opportunities
5. **Prepare Applications** - Generate MOI letters and practice IELTS
6. **Get Support** - Use the AI chatbot for guidance

## 🔐 Security Features

- Password hashing with PHP's built-in functions
- SQL injection prevention with prepared statements
- Session-based authentication
- Input validation and sanitization
- Role-based access control

## 🛠️ Customization

### Adding New Countries
- Use the admin interface or directly insert into the `countries` table
- Include: name, min_cgpa, min_ielts, requirements, costs, deadlines

### Adding Scholarships
- Insert into the `scholarships` table
- Include: name, country, min_cgpa, min_ielts, amount, deadline, requirements

### Customizing MOI Templates
- Add new templates to the `moi_templates` table
- Use placeholders like `[University Name]`, `[Program Name]` for personalization

## 📊 Performance Features

- **Eligibility Scoring Algorithm** - Weighted scoring based on CGPA, IELTS, and test scores
- **Risk Assessment** - Automatic alerts for low CGPA scores
- **Smart Filtering** - Efficient scholarship and country matching
- **Cached Queries** - Optimized database operations

## 🔮 Future Enhancements

- **PDF Generation** - Download MOI letters as PDFs
- **Email Notifications** - Automated deadline reminders
- **Advanced Analytics** - Detailed progress reports
- **Mobile App** - Native mobile application
- **Integration APIs** - Connect with external services

## 🐛 Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Verify XAMPP is running
   - Check database name is `studytrack360`
   - Ensure MySQL service is started

2. **Tables Not Created**
   - Check file permissions
   - Verify PHP has MySQL extension enabled
   - Check error logs in XAMPP

3. **Login Issues**
   - Clear browser cookies
   - Verify session configuration
   - Check database user permissions

### Error Logs
- Check XAMPP error logs: `C:\xampp\apache\logs\error.log`
- Enable PHP error reporting in `php.ini`

## 📞 Support

For technical support or feature requests:
- Check the FAQ section in the chatbot
- Review the error logs
- Ensure all prerequisites are met

## 📄 License

This project is developed for educational and demonstration purposes.

## 🎉 Success Stories

Students using StudyTrack360 have successfully:
- Improved their CGPA tracking and awareness
- Found suitable scholarships for their profiles
- Generated professional MOI letters
- Prepared effectively for IELTS exams
- Made informed decisions about study abroad destinations

---

**Built with ❤️ for students pursuing their study abroad dreams**
