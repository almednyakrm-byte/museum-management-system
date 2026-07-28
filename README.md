# نظام إدارة المتاحف (الجماهير، الزوار، المعروضات، المتطوعين)
==========================

## Overview & Project Purpose
---------------------------

نظام إدارة المتاحف هو تطبيق إلكتروني مصمم لتعزيز تجربة الزوار في المتاحف، وتحسين إدارة المعروضات والموارد البشرية. يهدف هذا المشروع إلى توفير منصة إدارة متكاملة لجماهير المتاحف، زوارها، المعروضات، ومتطوعيها.

### Features

* إدارة المعروضات: إضافة، تحديث، حذف المعروضات
* إدارة الزوار: إضافة، تحديث، حذف بيانات الزوار
* إدارة المتطوعين: إضافة، تحديث، حذف بيانات المتطوعين
* إدارة الجماهير: إضافة، تحديث، حذف بيانات الجماهير
* تقارير وتحليلات: إمكانية إنتاج تقارير وتحليلات حول الزوار والمعروضات

## Project Structure Mapping
---------------------------


.
├── docker-compose.yml
├── README.md
├── app
│   ├── __init__.py
│   ├── models
│   │   ├── __init__.py
│   │   ├── visitor.py
│   │   ├── exhibition.py
│   │   ├── volunteer.py
│   │   └── public.py
│   ├── routes
│   │   ├── __init__.py
│   │   ├── visitor_routes.py
│   │   ├── exhibition_routes.py
│   │   ├── volunteer_routes.py
│   │   └── public_routes.py
│   ├── templates
│   │   ├── base.html
│   │   ├── visitor.html
│   │   ├── exhibition.html
│   │   ├── volunteer.html
│   │   └── public.html
│   └── utils
│       ├── __init__.py
│       └── database.py
├── config
│   ├── __init__.py
│   └── database.py
├── requirements.txt
└── tests
    ├── __init__.py
    └── test_app.py


## Running the Environment
-------------------------

### Using Docker-Compose

1. Install Docker and Docker-Compose on your machine.
2. Clone this repository to your local machine.
3. Navigate to the project directory.
4. Run the following command to start the containers:
bash
docker-compose up

5. Once the containers are up and running, you can access the application at `http://localhost:5000` in your web browser.

### Using Virtual Environment

1. Install the required packages by running `pip install -r requirements.txt`.
2. Create a virtual environment by running `python -m venv venv`.
3. Activate the virtual environment by running `source venv/bin/activate` (on Linux/Mac) or `venv\Scripts\activate` (on Windows).
4. Run the application by running `python app.py`.

## Modules, Tables, and Roles
---------------------------

### Modules

* `visitor`: إدارة بيانات الزوار
* `exhibition`: إدارة المعروضات
* `volunteer`: إدارة بيانات المتطوعين
* `public`: إدارة بيانات الجماهير

### Tables

* `visitors`: بيانات الزوار
* `exhibitions`: المعروضات
* `volunteers`: بيانات المتطوعين
* `publics`: بيانات الجماهير

### Roles

* `admin`: إدارة جميع الموديلات
* `visitor_manager`: إدارة بيانات الزوار
* `exhibition_manager`: إدارة المعروضات
* `volunteer_manager`: إدارة بيانات المتطوعين
* `public_manager`: إدارة بيانات الجماهير

## Contact Developer Details
---------------------------

* Name: [Your Name]
* Email: [your email]
* Phone: [your phone number]

Note: Replace `[Your Name]`, `[your email]`, and `[your phone number]` with your actual contact details.

---

## 📧 للتواصل (Contact)
almednyakrm@gmail.com
