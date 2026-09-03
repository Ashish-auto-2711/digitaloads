# Specification: Digital Road (Agency & Partner Management System)

## 1. Executive Overview
Digital Road is a full-stack Agency & Partner Management System built with PHP, InsForge BaaS (Postgres + Auth), Vanilla JS/CSS, and Hostinger file storage.

## 2. Core Requirements
- **Theme**: Light Theme inspired by Claude AI aesthetics (`#FAF9F6` background, `#D97757` primary accent, `#E8B94A` secondary accent, `#1E1E1E` text).
- **Backend & Database**: InsForge BaaS REST API / JS SDK for Postgres DB & JWT Auth. Physical uploads hosted in Hostinger `public_html/uploads/` compressed via PHP GD.
- **Role Access**:
  - `admin`: Full access to `/admin` for partner approvals, JSON edit diffs, payment approvals, resource management, badge overrides, and PDF invoice generation.
  - `partner`: Access to `/partner-dashboard` for profile edit requests, lead registration, offline payment claims, commission tracking, Learning Hub (in-browser Base64 PDF viewer), and gamified leaderboards.
  - `client`: Access to `/client-dashboard` for order tracking, invoice downloads, and messaging.
- **Gamification Tiers**:
  - Bronze: 0-9 sales (20% commission)
  - Premium: 10-49 sales (25% commission)
  - Diamond: 50-99 sales (30% commission)
  - Sales God: 100+ sales (35% commission)

## 3. Approval Status
- **Status**: FINALIZED
