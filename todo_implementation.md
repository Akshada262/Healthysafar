# Implementation Plan for Weekday Menu–Based Subscription Flow

## Current Status
- Basic subscription plans with delivery_days implemented
- Weekly menu view for customers implemented
- Menu replacement with credits partially implemented
- Database migrations for menu changes exist

## Missing Features from Specification

### 1. Admin Controls (Priority: High)
- [ ] Add menu replacement enable/disable toggle per subscription plan (UI exists, needs backend validation)
- [ ] Add configurable replacement credit count per plan (UI exists, needs backend)
- [ ] Add configurable cutoff time per plan (UI exists, needs backend)
- [ ] Update subscription plan form to include these controls (partially done)

### 2. Locking Mechanism (Priority: High)
- [ ] Add "Locked for Preparation" status to subscription deliveries
- [ ] Implement automatic locking based on cutoff time
- [ ] Prevent menu changes when locked
- [ ] Add visual indicators for locked deliveries

### 3. Dashboard Indicators (Priority: Medium)
- [ ] Admin dashboard: Replacement usage trends
- [ ] Admin dashboard: Most replaced menus
- [ ] Customer dashboard: "X replacements remaining" indicator
- [ ] Real-time credit status display

### 4. Enhanced Admin Flow (Priority: Medium)
- [ ] Improve weekday menu assignment validation
- [ ] Add bulk menu assignment features
- [ ] Better error handling for invalid assignments

### 5. Enhanced Audit Logs (Priority: Low)
- [ ] Add dispute resolution fields to menu_changes table
- [ ] Add admin notes and resolution status
- [ ] Create admin interface for viewing/managing menu changes
- [ ] Add customer support tools for menu change disputes

## Implementation Steps

1. Update SubscriptionPlanModel to include new fields
2. Update SubscriptionModel to include locking fields
3. Update controllers to handle new logic
4. Update views to show new indicators
5. Add database migrations for new fields
6. Test all functionality
