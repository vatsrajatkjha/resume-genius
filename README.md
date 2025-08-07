# AI Professional Resume Builder

A sophisticated Laravel-based resume builder powered by Google Gemini AI that creates professional, ATS-optimized resumes tailored to specific roles and experience levels.

## 🚀 Features

### AI-Powered Resume Generation
- **Role-Based Optimization**: Tailors content to specific job roles and experience levels
- **Professional Summary Generation**: Creates compelling summaries using work experience
- **Work Experience Enhancement**: Improves job descriptions with action verbs and quantifiable achievements
- **Skills Generation**: AI-suggested skills based on work experience and target role
- **ATS Optimization**: Generates keywords for Applicant Tracking System compatibility
- **Resume Analysis**: Provides detailed feedback and improvement suggestions

### Professional Resume Management
- **Multiple Resume Templates**: Modern, Classic, and Creative styles
- **Comprehensive Data Model**: Supports detailed work experience, education, skills, certifications, projects, and languages
- **Resume CRUD Operations**: Create, read, update, delete, and duplicate resumes
- **PDF Generation**: Download professional PDF resumes
- **User Management**: Multi-user support with authentication

### Advanced Features
- **Quantified Achievements**: Track team size, budget managed, and specific achievements
- **Technology Tracking**: Record technologies used in each role
- **Experience Level Targeting**: Entry, Mid, Senior, and Executive level optimization
- **Real-time Preview**: Live resume preview as you build
- **Professional Templates**: Clean, modern designs optimized for ATS systems

## 🛠️ Technology Stack

- **Backend**: Laravel 12.x
- **Frontend**: Alpine.js, Tailwind CSS
- **AI Integration**: Google Gemini API
- **Database**: MySQL/PostgreSQL
- **PDF Generation**: HTML to PDF conversion
- **Authentication**: Laravel's built-in auth system

## 📋 Requirements

- PHP 8.2+
- Laravel 12.x
- MySQL/PostgreSQL
- Google Gemini API Key
- Composer
- Node.js & NPM

## 🚀 Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd resume-maker-laravel
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database**
   ```bash
   # Update .env file with your database credentials
   php artisan migrate
   ```

6. **Configure Gemini API**
   ```bash
   # Add your Gemini API key to .env file
   GEMINI_API_KEY=your_api_key_here
   ```

7. **Create storage link**
   ```bash
   php artisan storage:link
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   npm run dev
   ```

## 🏗️ Database Structure

### AiResume Model
- Personal information (name, email, phone, address, social links)
- Target role and experience level
- Professional summary
- Skills, education, certifications, projects, languages
- Template selection
- PDF storage path

### WorkExperience Model
- Job details (title, company, location, dates)
- Detailed descriptions with AI enhancement
- Quantified achievements and metrics
- Technologies used
- Team size and budget managed

## 🎯 Usage

### Creating a Resume

1. **Navigate to the AI Resume Builder**
   ```
   http://localhost:8000/ai-resume
   ```

2. **Fill in Personal Information**
   - Name, email, phone, address
   - Social media links (LinkedIn, GitHub, website)

3. **Set Target Position**
   - Specify target role (e.g., "Software Engineer")
   - Select experience level (Entry, Mid, Senior, Executive)
   - Choose template style

4. **Add Work Experience**
   - Enter job details and descriptions
   - Use AI to improve descriptions
   - Add quantified achievements and technologies

5. **Generate AI Content**
   - Generate professional summary from work experience
   - Generate relevant skills for your target role
   - Analyze resume for improvements

6. **Save and Download**
   - Save your resume
   - Generate and download PDF

### AI Features

#### Generate Professional Summary
- Analyzes work experience descriptions
- Creates role-specific, achievement-oriented summaries
- Optimizes for target experience level

#### Improve Work Descriptions
- Enhances job descriptions with action verbs
- Adds quantifiable achievements
- Makes content relevant to target role

#### Generate Skills
- AI-suggested skills based on work experience
- Role-specific skill recommendations
- Categorized by technical, soft skills, and industry-specific

#### Resume Analysis
- Provides detailed feedback on content strength
- Suggests improvements for better ATS compatibility
- Scores resume effectiveness (1-10)

## 🔧 API Endpoints

### Resume Management
```
POST   /ai-resume/resumes                    # Create resume
GET    /ai-resume/resumes/{id}               # Get resume
PUT    /ai-resume/resumes/{id}               # Update resume
DELETE /ai-resume/resumes/{id}               # Delete resume
POST   /ai-resume/resumes/{id}/duplicate     # Duplicate resume
```

### Work Experience
```
POST   /ai-resume/resumes/{id}/work-experiences    # Add work experience
PUT    /ai-resume/work-experiences/{id}            # Update work experience
DELETE /ai-resume/work-experiences/{id}            # Delete work experience
```

### AI Features
```
POST   /ai-resume/generate-summary           # Generate professional summary
POST   /ai-resume/improve-description        # Improve work description
POST   /ai-resume/generate-skills            # Generate skills
POST   /ai-resume/generate-keywords          # Generate ATS keywords
POST   /ai-resume/analyze-resume             # Analyze resume
POST   /ai-resume/generate-complete-resume   # Generate complete resume
```

### PDF Generation
```
POST   /ai-resume/resumes/{id}/generate-pdf  # Generate PDF
GET    /ai-resume/resumes/{id}/download-pdf  # Download PDF
```

## 🎨 Templates

### Modern Template
- Clean, professional design
- Blue color scheme
- Optimized for ATS systems
- Responsive layout

### Classic Template
- Traditional resume format
- Conservative styling
- Industry-standard layout

### Creative Template
- Modern, creative design
- Suitable for creative industries
- Visual elements and styling

## 🔒 Security Features

- CSRF protection on all forms
- Input validation and sanitization
- User authentication and authorization
- Secure file storage for PDFs
- API rate limiting (recommended)

## 🚀 Deployment

### Production Setup

1. **Environment Configuration**
   ```bash
   # Set production environment
   APP_ENV=production
   APP_DEBUG=false
   
   # Configure database
   DB_CONNECTION=mysql
   DB_HOST=your_db_host
   DB_DATABASE=your_db_name
   DB_USERNAME=your_db_user
   DB_PASSWORD=your_db_password
   
   # Configure Gemini API
   GEMINI_API_KEY=your_production_api_key
   ```

2. **Optimize for Production**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   composer install --optimize-autoloader --no-dev
   ```

3. **Set up Web Server**
   - Configure Nginx/Apache
   - Set up SSL certificate
   - Configure file permissions

### Docker Deployment

```dockerfile
FROM php:8.2-fpm

# Install dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www

# Copy application
COPY . .

# Install dependencies
RUN composer install --optimize-autoloader --no-dev

# Set permissions
RUN chown -R www-data:www-data /var/www

EXPOSE 9000
CMD ["php-fpm"]
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🆘 Support

For support and questions:
- Create an issue in the repository
- Check the documentation
- Review the code comments

## 🔮 Roadmap

- [ ] Advanced PDF generation with DomPDF
- [ ] Multiple language support
- [ ] Resume sharing and collaboration
- [ ] Integration with job boards
- [ ] Advanced analytics and insights
- [ ] Mobile app development
- [ ] AI-powered interview preparation
- [ ] Resume comparison tools

## 📊 Performance Optimization

- Database indexing on frequently queried fields
- Caching for AI responses
- Lazy loading for resume relationships
- Optimized image handling
- CDN integration for static assets

---

**Built with ❤️ using Laravel and Google Gemini AI**
