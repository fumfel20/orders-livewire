# 🚀 Laravel 12 + Livewire 3 Order Management System
### Cloud-Native Showcase Application (AWS Infrastructure & Docker Multi-Node)

![](public/images/image1.png)

## 📌 Project Overview
This project is a high-performance, cloud-ready demo application built with **Laravel 12** and **Livewire 3**. It showcases modern reactive frontend capabilities (`wire:navigate`, `#[Lazy]` components, client-side filtering) combined with an enterprise-grade **AWS Infrastructure provisioned via Terraform** and containerized deployment.

The application addresses seamless navigation and table state management without page reloads while maintaining high availability, scalability, and security in production.

---

## 🏗️ System Architecture & Infrastructure

The application is deployed on **AWS** using automated **Infrastructure as Code (IaC)** powered by **Terraform**.

```
                           +------------------------+
                           |  Internet / Clients    |
                           +-----------+------------+
                                       |
                                       v
                    +----------------------------------+
                    |  AWS ALB (Application Load Bal)  |
                    +------------------+---------------+
                                       |
                   +-------------------+-------------------+
                   |                                       |
                   v                                       v
     +---------------------------+           +---------------------------+
     |  EC2 Container Node 1     |           |  EC2 Container Node 2     |
     |  (laravel_app_node1)      |           |  (laravel_app_node2)      |
     |  Nginx + PHP 8.5 FPM      |           |  Nginx + PHP 8.5 FPM      |
     +-------------+-------------+           +-------------+-------------+
                   |                                       |
                   +-------------------+-------------------+
                                       |
                                       v
                    +----------------------------------+
                    |      AWS RDS (MySQL 8.4)         |
                    +----------------------------------+
```

### ☁️ AWS Cloud Components (Provisioned via Terraform)
- **AWS ALB (Application Load Balancer):** Distributes traffic across EC2 application nodes with health check routing.
- **AWS ECR (Elastic Container Registry):** Stores versioned, secure custom Docker container images (`orders-livewire-repo`).
- **AWS EC2 & Docker Runtime:** Multi-container production deployment running custom lightweight Nginx + PHP 8.5-FPM containers.
- **AWS RDS (MySQL 8.4):** Managed, isolated relational database in private subnets.
- **Terraform Remote State:** Remote backend hosted on AWS S3 with state locking via DynamoDB.

---

## 🛠️ Technology Stack

### Application & Frontend
| Technology / Tool | Purpose |
| :--- | :--- |
| **Laravel 12** | Backend framework, REST routing & core application logic |
| **Livewire 3 / 4** | Interactive SPA-like reactivity, `wire:navigate`, `#[Lazy]` |
| **TableFilter JS** | High-performance client-side table filtering |
| **flatpickr** | Lightweight, responsive date picker component |
| **TailwindCSS** | Utility-first UI styling |
| **Vite** | Asset bundling & modern HMR frontend pipeline |

### DevOps & Cloud Infrastructure
| Tool / Service | Purpose |
| :--- | :--- |
| **Terraform** | Infrastructure as Code (IaC) provisioning AWS cloud resources |
| **Docker & Docker Compose** | Containerization & local/production node orchestration |
| **AWS (ALB, EC2, RDS, ECR, S3)** | Cloud hosting, load balancing, managed database & registry |
| **Nginx & PHP 8.5 FPM** | Production-optimized web server runtime |

---

## 🚀 Getting Started

### 💻 Local Development (Laravel Sail)

1. Clone the repository and navigate into the project directory:
   ```bash
   git clone <repository-url>
   cd orders-livewire
   ```
2. Install PHP dependencies:
   ```bash
   composer install
   ```
3. Setup environment and key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Start the application via Laravel Sail:
   ```bash
   sail up -d
   sail artisan migrate:fresh --seed
   ```
5. Install and build frontend assets:
   ```bash
   npm install
   npm run dev
   ```

---

## 📄 License
This project is open-sourced under the [MIT License](LICENSE).
