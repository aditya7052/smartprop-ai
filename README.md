SmartProp AI — Omnichannel Real Estate Automation Platform

SmartProp AI is a full-stack real estate discovery and lead-automation web application built with Laravel (PHP 8.2+), MySQL, Bootstrap 5, the Google Gemini API, and the Telegram Bot API.
Instead of relying on static contact forms or third-party no-code tools, this platform uses a custom PHP service layer to qualify buyers, search live property inventory, score lead intent, and schedule site visits automatically across both a public web chat widget and a 24/7 Telegram AI bot.

Key Features


1. Public Customer Portal (/)

• Responsive Property Showcase: Mobile-first Bootstrap 5 interface with dynamic search filters (Location/Sector, BHK configuration, and Max Budget).
• Floating Omnichannel Web Chat: Built-in AJAX chat widget allowing website visitors without Telegram to converse with the AI advisor in real time.
• Instant Callback Lead Capture: Direct inquiry form synced with the central MySQL CRM database.

2. AI Automation Engine (PropertyAiService)

• Structured JSON AI Outputs: Integrates with Google's Gemini API using strict JSON schema enforcement to simultaneously generate natural-language replies and extract structured CRM data (budget, preferred_location, lead_score).
• Context-Aware Inventory Matching: Injects live available MySQL listings and recent conversation history into the AI prompt so recommendations reflect real-time availability.
• Automated Appointment Booking: Detects buyer intent to schedule a site visit and automatically inserts confirmed records into the appointments table.

3. Telegram Bot Integration (/api/telegram/webhook)

• Secured Webhook Endpoint: Validates incoming Telegram updates using the X-Telegram-Bot-Api-Secret-Token header.
• Shared Business Logic: Connects directly to PropertyAiService, ensuring identical AI behavior across mobile Telegram chats and browser sessions.

4. Agent Admin Dashboard (/admin)

• Property Inventory CRUD: Create, view, and delete listings with automated Indian currency formatting (Lac / Cr).
• AI Lead CRM (/admin/leads): Tracks captured buyers, source channel (Telegram Bot vs. Website Chat), extracted budget, and AI-assigned lead temperature (Hot, Warm, Cold).
• Site Visit Scheduler (/admin/appointments): Displays all AI-booked property visits with buyer details and timestamps.

Tech Stack

• Backend: PHP 8.2+, Laravel 11
• Database: MySQL (Eloquent ORM, Migrations, Seeders)
• AI & Messaging: Google Gemini REST API, Telegram Bot API (Webhooks)
• Frontend: Blade Templates, Bootstrap 5.3, Bootstrap Icons, Vanilla JS (fetch API)
• Deployment: Docker, Apache, Render / Cloud MySQL

System Architecture

Show Code
Download diagram SVG

Local Installation & Setup


1. Clone the Repository

bash
git clone https://github.com/YOUR_USERNAME/smartprop-ai.git
cd smartprop-ai
Use code with caution.

2. Install Dependencies

bash
composer install
Use code with caution.

3. Configure Environment Variables

Copy the example environment file and generate an application key:
bash
cp .env.example .env
php artisan key:generate
Use code with caution.
Update .env with your MySQL credentials and API keys:
env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smartprop_ai
DB_USERNAME=root
DB_PASSWORD=

TELEGRAM_BOT_TOKEN=your_telegram_bot_token
TELEGRAM_WEBHOOK_SECRET=your_custom_webhook_secret
GEMINI_API_KEY=your_google_gemini_api_key
GEMINI_MODEL=gemini-3.5-flash-lite
Use code with caution.

4. Run Migrations & Seed Sample Properties

bash
php artisan migrate
php artisan db:seed --class=PropertySeeder
Use code with caution.

5. Start the Application

bash
php artisan serve
Use code with caution.
• Customer Frontend: http://127.0.0.1:8000
• Admin Dashboard: http://127.0.0.1:8000/admin/properties

6. Register Telegram Webhook (Optional for Local Testing)

Expose port 8000 over HTTPS (e.g., via Cloudflare Tunnel or ngrok) and register your webhook:
bash
curl -X POST "https://api.telegram.org/bot<YOUR_BOT_TOKEN>/setWebhook" \
     -d "url=<YOUR_HTTPS_URL>/api/telegram/webhook" \
     -d "secret_token=<YOUR_WEBHOOK_SECRET>"
Use code with caution.

License

This project is open-source and available under the MIT License.
