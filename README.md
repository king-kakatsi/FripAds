# Frip Ads

**Frip Ads** is a modern, full-stack e-commerce website that allows everyone to post his or her thrifts. It demonstrates a clean, professional MVC architecture using Laravel php-framework, HTML and TailWind CSS. The project is designed to be easy to run, understand, and extend—perfect for learning.


## 🛠️ Technologies Used
- **Backend:** Laravel (PHP)
- **Frontend:** HTML & TailWind CSS
- **Server** MySQL
- **Dev Tools:** VS Code, Git


## ✅ Fonctionnalities we want to implement
- Authentication system (register, login, logout)
- Add, modify, delete... items (CRUD)
- Ads listview
- Role management (admin/user)
- Form to post ads
- Conditional display of buttons based on ownership (delete, modify)
- UI responsive with Tailwind


## 🚀 Get started

### 1. Requirements
- VsCode
- composer

### 2. Clone the repository
```bash
git clone git@github.com:EpitechCodingAcademyPromo2025/C-DEV-120-COT-1-1-freeads-leroi.kakatsi.git
```

### 3. CDN is in use in this project but you can install tailwind packages
```bash
npm install tailwindcss @tailwindcss/cli
npx @tailwindcss/cli -i ./src/input.css -o ./src/output.css --watch
```

### 3. sql database
- create .env file in the root folder and change values with your sql db user, password...
- Grant to user previleges on this database. 
```bash
sudo mysql
GRANT ALL PRIVILEGES ON my_shop.* TO 'you_user'@'localhost';
FLUSH PRIVILEGES;
exit;
mysql -u your_user -p < path_or_url_to_project/my_shop.sql
```

### 4. Update the project and get hidden files
```bash
composer update;
```

### 5. Migrations
```bash
php artisan migrate;
```



## Authors - TechX team
### 👤 Members:

#### Leroi Kakatsi
- **Email:** leroi.kakatsi@epitech.eu
- **WhatsApp:** +233 53 561 0908
- **Portfolio:** [kingweb.pythonanywhere.com](https://kingweb.pythonanywhere.com)

#### Gloria Ago
- **Email:** enagnon.ago@epitech.eu
- **WhatsApp:** +229 61 85 48 48
- **Portfolio:** [my linkedIn](www.linkedin.com/in/gloria-enagnon-ago-65345421b)

#### Kamal-Dine Moustapha 
- **Email:** kamal-dine.moustapha@epitech.eu
- **WhatsApp:** +229 01 90 11 39 49

Feel free to reach out for questions, suggestions, or collaboration!


## 📖 License
MIT (Feel free to use, learn, and adapt!) 
