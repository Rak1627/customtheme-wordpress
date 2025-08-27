# Custom WordPress Theme - Psychotherapist Website

A modern, responsive WordPress theme designed for mental health professionals and psychotherapists.

## 🎯 Features

### Design & Layout
- **Modern Design** - Clean, professional layout
- **Fully Responsive** - Mobile-first design approach
- **Bootstrap 5** - Latest framework integration
- **Font Awesome Icons** - Comprehensive icon library

### Advanced Custom Fields (ACF) Integration
- **Dynamic Content Management** - Easy content updates
- **Custom Page Templates** - Home, About, Services, Contact pages  
- **Options Panels** - Global settings for header/footer
- **Font Awesome Icon Picker** - Built-in icon selection

### Custom Post Types
- **Services** - Therapy services management
- **Testimonials** - Client reviews system
- **Articles** - Blog/article management  
- **Certificates** - Professional credentials display

### Key Sections
- **Hero Section** - Dynamic hero with counters
- **Services Section** - Therapy services showcase
- **About Section** - Doctor information with video
- **Testimonials** - Client feedback carousel
- **Gallery** - Photo gallery management
- **Blog System** - Full WordPress blog integration

## 🛠️ Technical Stack

- **WordPress** - Latest version compatibility
- **PHP** - Clean, secure code
- **Advanced Custom Fields (ACF)** - Dynamic content management
- **Bootstrap 5** - Responsive framework
- **Font Awesome** - Icon library
- **jQuery** - Enhanced interactions
- **Slick Carousel** - Image/content sliders

## 📁 File Structure

```
customtheme/
├── assets/
│   ├── css/          # Stylesheets
│   ├── js/           # JavaScript files
│   ├── images/       # Theme images
│   └── fonts/        # Font files
├── inc/              # Theme includes
├── template-parts/   # Reusable template parts
├── functions.php     # Theme functions
├── style.css         # Main stylesheet
├── header.php        # Header template
├── footer.php        # Footer template
├── front-page.php    # Homepage template
├── page-about.php    # About page template
├── page-services.php # Services page template
├── page-contact.php  # Contact page template
└── ACF_FIELDS_LIST.txt # ACF fields documentation
```

## 🚀 Installation

### Prerequisites
- WordPress 5.0+
- PHP 7.4+
- Advanced Custom Fields (ACF) plugin

### Setup Steps

1. **Download Theme**
   ```bash
   git clone https://github.com/yourusername/customtheme.git
   ```

2. **Upload to WordPress**
   - Upload `customtheme` folder to `/wp-content/themes/`
   - Activate theme in WordPress Admin

3. **Install Required Plugins**
   - Advanced Custom Fields (Free version)

4. **Import ACF Fields**
   - Create field groups as per `ACF_FIELDS_LIST.txt`
   - Set proper location rules

5. **Configure Settings**
   - Go to Theme Options → Header/Footer
   - Add logos, contact info, social media links

## 📋 ACF Field Groups Setup

### Required Field Groups:

1. **Header Settings** (Options Page)
2. **Footer Settings** (Options Page)
3. **Home Section** (Front Page Template)
4. **About Page Settings** (About Page Template)
5. **Service Settings** (Service Post Type)
6. **Testimonial Settings** (Testimonial Post Type)

*Detailed field setup instructions available in `ACF_FIELDS_LIST.txt`*

## 🎨 Customization

### Colors & Styling
- Edit `style.css` for custom styling
- Main color scheme uses CSS variables
- Bootstrap utility classes available

### Add New Sections
1. Create new ACF field group
2. Add fields with proper location rules
3. Update template files to display fields

### Font Awesome Icons
- Built-in icon picker for services
- 60+ pre-selected icons available
- Easy to extend with more icons

## 📱 Page Templates

- **Front Page** - Homepage with all sections
- **About Page** - Doctor info, gallery, certificates
- **Services Page** - Services listing and details
- **Contact Page** - Contact form and information
- **Blog Pages** - Article listing and single posts

## 🔧 Custom Post Types

### Services
- Service title, description
- Font Awesome icon selection
- Featured image support

### Testimonials  
- Client name, designation
- Star rating system
- Client photo upload

### Articles
- Enhanced blog posts
- Reading time calculation
- Author information

### Certificates
- Professional credentials
- Year and organization
- Verification links

## 🌐 Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- IE11+ (limited support)

## 📄 License

This theme is licensed under the GPL v2 or later.

## 🤝 Contributing

1. Fork the repository
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📞 Support

For support and questions:
- Create an issue on GitHub
- Check `ACF_FIELDS_LIST.txt` for field setup
- Review WordPress Codex for general WP questions

## 📊 Features Overview

| Feature | Status | Description |
|---------|--------|-------------|
| ✅ Responsive Design | Complete | Mobile-first approach |
| ✅ ACF Integration | Complete | Dynamic content management |
| ✅ Custom Post Types | Complete | Services, testimonials, etc. |
| ✅ Icon Picker | Complete | Font Awesome integration |
| ✅ Blog System | Complete | Full WordPress blog |
| ✅ SEO Optimized | Complete | Clean, semantic HTML |
| ✅ Performance | Complete | Optimized assets |

---

**Built with ❤️ for mental health professionals**