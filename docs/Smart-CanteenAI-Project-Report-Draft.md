# Smart CanteenAI
## A Multi-Tenant SaaS-Based Canteen Management System with AI Assistance

**Project Report — Working Manuscript**

Submitted by: **[Student name(s) and ID(s) to be added]**<br>
Department: **[Department to be added]**<br>
University: **[University to be added]**<br>
Supervisor: **[Supervisor name and designation to be added]**<br>
Submission date: **[Month, Year to be added]**

> Draft status: The title and chapter structure are provisional. Some front matter, authenticated screenshots, deployment details, and institution-specific formatting remain to be completed after verification.

---

## Abstract

Canteen operations involve recurring activities such as maintaining member records, publishing meal schedules, collecting meal orders, recording payments and expenses, communicating with users, and preparing periodic statements. When these activities are handled through separate manual processes, administrators may face duplicated data entry, delayed communication, and difficulty obtaining a consistent view of daily operations. This project presents **Smart CanteenAI**, a web-based canteen management platform designed to organize these activities and support multiple independent canteens through a shared software service.

The system follows a multi-tenant software-as-a-service (SaaS) model. A platform administrator can manage canteens, subscription plans, platform-level settings, and support. Each tenant has its own administrator and members, and tenant-owned records are scoped to that canteen. The application includes role-based access, member registration, meal-menu and order management, payment records, monthly statements, bazar-cost tracking, notifications, support conversations, and delivery management. It also provides an AI-assisted interface for selected information and workflows. AI-generated actions are presented for review and require explicit confirmation before supported changes are applied.

The implementation uses a Laravel API backend and a Next.js web frontend. The backend applies tenant context, authorization middleware, and tenant-scoped data access; the frontend provides separate platform, tenant-administration, and member experiences. This report documents the project background, requirements, architecture, design, implementation, and evaluation. Final quantitative testing results, deployment evidence, and institution-specific front matter will be added after the project environment and academic requirements are confirmed.

**Keywords:** Canteen management, multi-tenant SaaS, meal ordering, Laravel, Next.js, AI-assisted workflow

---

## Provisional Table of Contents

### Preliminary Pages
- Title page
- Supervisor's certificate
- Declaration
- Acknowledgment
- Abstract
- Table of contents
- List of figures
- List of tables
- Abbreviations

### Chapters
1. Introduction
2. Background and Related Work
3. Requirements Analysis
4. System Analysis and Design
5. Implementation
6. Testing and Evaluation
7. Conclusion and Future Work

### End Matter
- References
- Appendices: selected screenshots, test cases, data dictionary, and user guide

### Provisional List of Figures

Page numbers will be added after final document layout.

- Figure 4.1. High-level Smart CanteenAI component architecture.
- Figure 4.2. Tenant-scoped request lifecycle.
- Figure 4.3. Representative role-based use cases.
- Figure 4.4. Conceptual entity relationship overview.
- Figure 5.1. Public landing page.
- Figure 5.2. Member login.
- Figure 5.3. Platform administrator login.
- Figure 5.4. Platform password recovery.
- Figure 5.5. Tenant workspace registration.
- Figure 5.6. Member dashboard with illustrative sample values.
- Figure 5.7. Member meal orders with an illustrative sample order.
- Figure 5.8. Member meal schedule with illustrative values.
- Figure 5.9. Business-style order invoice preview using fictional details.

---

# Chapter 1: Introduction

## 1.1 Background

Canteens serve communities in educational institutions, workplaces, and other organizations. Their daily operation depends on several related activities: maintaining a list of members, deciding which meals are available, collecting meal requirements, calculating charges, recording payments and costs, and sharing updates. These activities are connected. For example, an order contributes to meal preparation, while recorded payments and costs contribute to a member's balance and the canteen's financial records.

When operational information is kept in separate notebooks, spreadsheets, or messaging conversations, staff may need to enter the same information more than once. It can also be difficult to identify the latest version of a meal order, find a previous statement, or communicate a change to the correct group of people. These difficulties become more significant when a service supports several canteens, each with its own administrators, members, meal settings, and records.

Smart CanteenAI is a web-based system intended to bring these workflows into one application. It treats each canteen as a separate tenant in a shared SaaS platform. The platform administrator manages tenant-level service operations, while a tenant administrator manages the canteen's day-to-day data. Members use a separate interface to view relevant information, place meal orders, review payment and statement information, receive notifications, and communicate with the administration.

The system also includes an AI-assisted interface for selected questions and operational tasks. The assistant is an optional interaction layer over application capabilities: it does not replace the backend's authorization and validation rules. Where a supported action can change data, the application presents a draft and requires explicit confirmation before applying the change.

## 1.2 Problem Statement

A canteen management process must coordinate people, dates, meal quantities, rates, expenses, payments, and communication. A fragmented process can make it harder to:

- maintain a consistent record of members and their roles;
- collect and update meal orders before a service date;
- distinguish meal orders, payment records, and settlement status;
- prepare and retrieve monthly statements;
- track daily operating expenses;
- communicate announcements and support requests;
- prevent one canteen's records from being exposed to another canteen; and
- operate a shared service while retaining tenant-specific configuration and billing.

The project addresses these requirements by implementing a centralized application with role-specific interfaces and tenant-scoped data access. The goal is not merely to digitize individual forms, but to connect the recurring workflows in a system whose access rules are enforced by the backend.

## 1.3 Project Aim

The aim of this project is to design, implement, and evaluate a multi-tenant web-based canteen management platform that supports core meal, member, payment, communication, and subscription workflows while maintaining separation between participating canteens.

## 1.4 Project Objectives

The project has the following objectives:

1. Provide a platform-administration area for managing tenants, plans, platform settings, and support conversations.
2. Provide tenant administrators with tools to manage members, meal settings, meal orders, payment information, expenses, delivery operations, and communications.
3. Provide members with an interface for placing eligible meal orders, reviewing their own records, receiving updates, and contacting the administration.
4. Enforce role-based authorization and tenant-level data boundaries in backend requests.
5. Support tenant subscriptions and subscription-payment workflows.
6. Provide notification and support features that work across the appropriate user roles.
7. Add AI assistance for selected questions and draft-based tasks, retaining application-side validation and confirmation for supported changes.
8. Evaluate the implemented system with repeatable tests and document the results using measured evidence.

## 1.5 Motivation

The project is motivated by the need to reduce the administrative effort involved in recurring canteen operations and to make records easier to access and manage. A shared SaaS platform can make it possible to operate multiple canteens without treating all users and records as one undifferentiated group. Role-specific screens can also present each user with the functions relevant to their responsibilities.

Another motivation is to make common administrative information easier to retrieve. Searchable records, reports, notifications, and support conversations can reduce dependence on isolated communication channels. The AI-assisted interface explores a conversational way to access selected capabilities while keeping data access and updates under the application's normal authorization controls.

## 1.6 Project Scope

The implemented scope includes:

- tenant identification and tenant-specific access context;
- platform, tenant-administrator, and member roles;
- tenant and subscription-plan administration;
- tenant registration and member registration flows;
- meal schedules, meal rates, and meal-order workflows;
- payment records and monthly statement views;
- daily bazar-cost tracking;
- member and tenant notifications;
- browser push notifications where configured;
- support conversations and member-to-administrator chat;
- delivery settings and delivery-partner management;
- platform and tenant settings for selected integrations; and
- AI-assisted information and selected draft-confirmation workflows.

The project is delivered as a web application with a Laravel API and a Next.js frontend. The exact deployment configuration, supported browser matrix, and production service settings will be documented after they are verified in the target environment.

The scope does not claim that every possible canteen process is automated. Features such as accounting compliance, inventory procurement, payroll, or native mobile applications will be treated as outside the current implementation unless later evidence confirms otherwise.

## 1.7 Development Methodology

The project was developed iteratively. Existing canteen workflows were represented as application features and refined through implementation and regression testing. The backend and frontend are maintained as separate application areas: the backend exposes authenticated API operations, while the frontend presents role-specific routes and interfaces.

The development process can be summarized as:

1. identify user roles and operational workflows;
2. translate workflows into functional and non-functional requirements;
3. design tenant, user, subscription, meal, payment, and communication data structures;
4. implement backend endpoints and authorization boundaries;
5. implement role-specific frontend pages and API integration;
6. test important paths and permission boundaries;
7. refine the interface and document verified behavior.

The final report will include the actual test commands, test cases, measured results, and environment information used for the submitted version. It will not present unexecuted tests or unverified deployment properties as completed evidence.

## 1.8 Limitations

The system depends on correct configuration of the application server, database, mail delivery, payment gateway, and optional realtime, push-notification, and AI integrations. Availability and behavior of those external services may differ between development and production. AI responses can also be incomplete or ambiguous; therefore, the application must validate structured responses and require confirmation for supported state-changing actions.

The present report draft does not yet include quantitative usability findings or production performance measurements. These will be added only if corresponding evaluations are conducted. Deployment details, institution-specific formatting, and final screenshots are also pending verification.

## 1.9 Organization of the Report

This report is organized into seven chapters. Chapter 1 introduces the project, its motivation, objectives, scope, methodology, and limitations. Chapter 2 will discuss the technical background and related systems. Chapter 3 will specify users, functional requirements, non-functional requirements, and use cases. Chapter 4 will explain the system architecture, tenant model, database design, API interactions, and interface design. Chapter 5 will describe the implementation of the backend, frontend, integrations, and principal workflows. Chapter 6 will present the testing approach, test cases, results, and limitations of the evaluation. Chapter 7 will summarize the project and identify possible future improvements.

---

# Chapter 2: Background and Related Work

## 2.1 Canteen Management as an Information System

A canteen management application is an information system for recurring operational records rather than a single ordering form. Member identity, meal availability, meal quantities, rates, payments, operating costs, and messages are related data. A useful system must preserve those relationships over time so that an order can be associated with the correct member and service date, and financial summaries can be derived from recorded activity.

The requirements for Smart CanteenAI were therefore organized around the operational roles and the lifecycle of the records. Members submit their own requests and view personal information. Tenant administrators manage the canteen's configuration and records. Platform administrators manage the service across tenants. These roles share an application but do not share the same authority or data scope.

## 2.2 Software as a Service and Multi-Tenancy

Software as a service (SaaS) delivers application capabilities to customers through a managed service. In a multi-tenant design, multiple customers use the service while each customer's users and data remain logically associated with that customer. Microsoft describes tenants as distinct from users: one tenant can represent an organization or group containing multiple users [1].

This distinction is central to Smart CanteenAI. A tenant represents one canteen workspace, not one individual account. A tenant can contain an administrator, members, meal settings, orders, payment records, and other operational data. The platform administrator has cross-tenant operational responsibilities; tenant administrators and members work inside their own tenant context.

Multi-tenancy introduces requirements beyond adding a tenant identifier to a table. The application must resolve the tenant for each request, associate authenticated users with that tenant, scope data access consistently, and ensure that administrative functions intentionally cross the tenant boundary only where required. The implementation uses a tenant context resolved from the request's tenant slug. Tenant-owned Eloquent models apply a tenant scope, and middleware checks membership, role, account status, and subscription status on the applicable routes.

## 2.3 Web Application and API Architecture

Smart CanteenAI separates the browser-facing frontend from the Laravel API. The frontend is implemented with Next.js and React. Next.js App Router uses a file-system routing model and supports server and client components as part of its application architecture [3]. In this project, the frontend provides route families for platform administration, tenant administration, and members.

The backend is implemented with Laravel. Laravel Sanctum provides authentication options for SPAs and token-based APIs, including the ability to protect routes and revoke API tokens [2]. The project uses authenticated API routes and role-aware middleware to protect operations. The browser-facing frontend communicates with the backend through a same-origin API proxy, while the Laravel application remains responsible for authorization and data validation.

This separation allows the frontend to focus on interaction and presentation while keeping business rules and record access in the backend. The backend remains the enforcement point even when an action is initiated through an assistant or an administrative screen.

## 2.4 Authentication, Authorization, and Tenant Boundaries

Authentication establishes who is making a request; authorization determines what that authenticated principal may do. OWASP emphasizes that a successful login does not itself authorize every operation, and recommends least privilege, explicit trust boundaries, and tests that validate permissions [4].

The project applies this distinction through several layers:

- the user authenticates through a role-specific login flow;
- the request is associated with a tenant where the endpoint is tenant-scoped;
- membership middleware checks that the authenticated account belongs to the resolved tenant and is active;
- role middleware restricts platform-administrator, tenant-administrator, and member operations;
- model-level tenant scopes constrain tenant-owned data access; and
- selected routes additionally require an active or permitted subscription state.

These controls are complementary. A role check alone would not ensure that an administrator belongs to the requested canteen, and a tenant filter alone would not prevent a member from invoking an administrator-only action. The system therefore uses both identity/role checks and tenant-scoped data access.

## 2.5 AI-Assisted Workflows

An AI assistant can provide a conversational interface for retrieving information or preparing supported actions. It must not be treated as an authority for application access. The application must determine what data the current user may access and validate any proposed change.

The project routes assistant requests through a configured n8n webhook. The n8n Webhook node can receive requests, start a workflow, and return a response to the calling application [5]. The workflow uses a Gemini model for language understanding and returns a constrained response shape. Laravel validates that response and determines whether it is an informational answer, a clarification, or a supported draft.

For supported state-changing tasks, the assistant produces a draft rather than directly modifying records. The browser presents the action for review, and the backend requires explicit confirmation before applying it. Google documents structured outputs as a way to constrain model responses to a supplied JSON schema [6]; regardless of model output format, this project treats the model response as untrusted input and performs application-side validation.

## 2.6 High-Level Comparison of Operating Approaches

The following table compares common process characteristics with the design goals of this project. It is a requirements-oriented comparison, not a measured market survey.

| Area | Fragmented/manual process | Single-workspace application | Smart CanteenAI design |
|---|---|---|---|
| Workspace model | Records may be distributed across separate files or channels | One canteen is represented in one application workspace | Multiple canteen workspaces share a service with tenant-scoped records |
| Roles | Responsibilities may be managed informally | Roles can be defined for one organization | Platform administrator, tenant administrator, and member responsibilities are separated |
| Meal workflow | Orders may be collected through different channels | Meal features support one canteen | Meal settings and orders are associated with the selected tenant |
| Periodic records | Statements may require manual collation | Reports are available for one workspace | Payment and statement views are available within tenant and member scopes |
| Communication | Messages may be difficult to trace with operational records | Application messages are limited to one organization | Notifications and support conversations are available to appropriate roles |
| Service administration | Each installation may need separate administration | One installation is operated for one organization | Tenant status, plans, subscriptions, and platform settings are managed centrally |
| AI assistance | Not ordinarily integrated with application workflows | May be added for local information | Assistant requests pass through backend validation, with explicit confirmation for supported actions |

## 2.7 Chapter Summary

This chapter introduced the project domain, SaaS multi-tenancy, the frontend/API architecture, authorization concerns, and the purpose of the AI-assisted interface. These concepts inform the system requirements and design presented in the next chapters. The cited documentation provides technical background; it does not substitute for testing the behavior of this specific application.

# Chapter 3: Requirements Analysis

## 3.1 Stakeholders and User Roles

The system has three principal application roles and several external service participants.

| Stakeholder | Main responsibility | Typical system access |
|---|---|---|
| Platform administrator | Operates the SaaS platform and oversees tenant-level service administration | Tenant and plan management, platform settings, platform notifications, support, and selected tenant status actions |
| Tenant administrator | Operates one canteen workspace | Member, meal, payment, expense, delivery, notification, and tenant support management |
| Member | Uses the services of one canteen | Personal meal orders, statements, payment information, notifications, profile, and support |
| Payment gateway | Processes online payment requests and returns payment status | External payment flow; only configured payment operations are in scope |
| Email/push/realtime services | Deliver account verification, notifications, or live events | Optional integrations configured for the deployment |
| AI workflow service | Processes assistant prompts and returns a constrained response | Receives only the context required for the selected assistant capability |

## 3.2 Functional Requirements

The following requirements describe implemented or repository-visible capabilities. Final wording will be reconciled with the submitted build and the institution's preferred specification format.

| ID | Requirement | Primary role |
|---|---|---|
| FR-01 | The system shall allow a visitor to discover or select an active canteen where public tenant discovery is enabled. | Visitor |
| FR-02 | The system shall provide separate authentication flows for platform administrators and tenant users. | All roles |
| FR-03 | The system shall support tenant registration and verification workflows. | Tenant applicant |
| FR-04 | The system shall support member registration and verification workflows. | Member applicant |
| FR-05 | The system shall associate each tenant user and tenant-owned operational record with one tenant. | System |
| FR-06 | The system shall restrict platform administration endpoints to platform administrators. | Platform administrator |
| FR-07 | The system shall restrict canteen administration operations to authorized administrators belonging to the active tenant. | Tenant administrator |
| FR-08 | The system shall allow platform administrators to create and manage tenant workspaces and subscription plans. | Platform administrator |
| FR-09 | The system shall expose the current subscription and available plans to the tenant administrator and support subscription checkout. | Tenant administrator |
| FR-10 | The system shall allow tenant administrators to manage member accounts and relevant member status. | Tenant administrator |
| FR-11 | The system shall allow authorized users to view meal schedules and meal rates for the active tenant. | Tenant administrator, member |
| FR-12 | The system shall allow members to place meal orders subject to the configured business rules. | Member |
| FR-13 | The system shall allow authorized administrators to review and manage meal-order records. | Tenant administrator |
| FR-14 | The system shall store payment records and provide member-appropriate payment and statement views. | Tenant administrator, member |
| FR-15 | The system shall allow tenant administrators to record and manage daily bazar costs. | Tenant administrator |
| FR-16 | The system shall provide notification creation and recipient-specific notification views. | Tenant administrator, platform administrator, member |
| FR-17 | The system shall support member-to-administrator and tenant-to-platform support conversations. | All roles |
| FR-18 | The system shall support delivery configuration and delivery-partner management within a tenant. | Tenant administrator |
| FR-19 | The system shall allow users to manage eligible browser push subscriptions when the integration is configured. | Authenticated user |
| FR-20 | The system shall allow selected roles to request information from the AI assistant within their authorized scope. | Member, tenant administrator, platform administrator |
| FR-21 | The system shall require explicit confirmation and repeat server-side validation before applying assistant-drafted changes. | Authorized user |
| FR-22 | The system shall support platform password recovery through a restricted verification and reset flow. | Platform administrator |

## 3.3 Non-Functional Requirements

These requirements are design goals. Quantitative acceptance thresholds must be added only after the project environment and evaluation method are confirmed.

| ID | Quality attribute | Requirement |
|---|---|---|
| NFR-01 | Security | Protected operations shall require authentication and authorization appropriate to the requested role and tenant. |
| NFR-02 | Tenant isolation | Tenant-owned data shall be scoped to the current tenant, and cross-tenant access shall be denied unless a platform operation explicitly requires it. |
| NFR-03 | Data integrity | Database constraints, validation, and transactional operations shall preserve valid relationships between users, tenants, orders, subscriptions, and payments. |
| NFR-04 | Usability | The frontend shall provide role-appropriate navigation, validation feedback, and responsive layouts for supported screen sizes. |
| NFR-05 | Maintainability | Backend responsibilities shall be organized through Laravel routes, middleware, models, and controllers; frontend responsibilities shall use the existing Next.js component and route structure. |
| NFR-06 | Availability | Core canteen workflows shall remain usable when optional realtime or AI integrations are unavailable, subject to the application's configured dependencies. |
| NFR-07 | Privacy | External AI requests shall be limited to the information required for a supported interaction, and sensitive account or payment data shall not be sent unnecessarily. |
| NFR-08 | Compatibility | The web interface shall be evaluated on the target browsers and device sizes selected for the final demonstration. |
| NFR-09 | Auditability | Sensitive assistant-driven changes shall have an auditable confirmation path. |

## 3.4 Use-Case Summaries

### UC-01: Register a Tenant

- **Primary actor:** Tenant applicant
- **Preconditions:** The public registration endpoint is available.
- **Main flow:** The applicant submits the required workspace and administrator details, verifies the required contact method, and completes registration. The system creates a tenant workspace and associates the initial administrator with that tenant.
- **Alternative flow:** Invalid or expired verification data is rejected and the applicant must correct the information or request a new verification code.
- **Postcondition:** A tenant workspace is available according to its initial status and subscription rules.

### UC-02: Place a Meal Order

- **Primary actor:** Member
- **Preconditions:** The member is authenticated, active, belongs to the resolved tenant, and has access to the relevant ordering period.
- **Main flow:** The member views the available meal settings, selects the service date and meal quantities, reviews any applicable delivery or parcel option, and submits the order. The backend validates the request and stores a tenant-scoped order.
- **Alternative flow:** If the member is inactive, belongs to a different tenant, submits invalid quantities, or misses the applicable order window, the backend rejects the request with an appropriate response.
- **Postcondition:** A valid order is stored and can be retrieved by authorized tenant staff and the member within their respective scopes.

### UC-03: Review a Member's Operational Records

- **Primary actor:** Member
- **Preconditions:** The member is authenticated and active in the selected tenant.
- **Main flow:** The member opens the relevant meal, payment, or statement view. The frontend requests the data through an authenticated API operation. The backend scopes the result to the member and tenant.
- **Alternative flow:** Requests that do not match the authenticated user's ownership or tenant context are denied or return no accessible record.
- **Postcondition:** The member sees only information authorized for that account.

### UC-04: Confirm an Assistant-Drafted Action

- **Primary actor:** Authorized administrator
- **Preconditions:** The user is authenticated, the requested action is supported for that role, and any required integration is available.
- **Main flow:** The user describes a task to the assistant. The backend sends only permitted context to the configured workflow service. The assistant returns a structured answer or draft. The application validates the response, presents an exact preview, and asks the user to confirm. On confirmation, the backend rechecks authorization and relevant current values before applying the operation.
- **Alternative flow:** If the model response is malformed, the target is ambiguous, the draft is stale, or the integration is unavailable, the system rejects the request or asks the user to clarify.
- **Postcondition:** A supported action is applied only after explicit confirmation and server-side validation; otherwise, no mutation is performed.

## 3.5 Constraints and Assumptions

- Every tenant-scoped request must resolve an active tenant, except for explicitly public or platform-level routes.
- The backend, not the browser, is the authority for access checks and data mutations.
- A tenant subscription may limit access to subscription-protected operations.
- Payment, email, push, realtime, and AI integrations require environment or platform-level configuration.
- AI output is untrusted and must be validated before it affects application state.
- Final availability, performance, accessibility, and browser-support claims require measurement in the deployment environment.

## 3.6 Chapter Summary

This chapter defines the system's main roles, functional capabilities, quality goals, and representative use cases. The next chapter translates those requirements into a system architecture and data design.

# Chapter 4: System Analysis and Design

## 4.1 Architectural Overview

Smart CanteenAI uses a browser-based frontend and a separate Laravel API backend. The frontend handles navigation, forms, dashboards, and interaction state. The API handles authentication, tenant resolution, business validation, authorization, persistence, and integration calls.

![High-level Smart CanteenAI component architecture](./figures/system-architecture.svg)

**Figure 4.1.** High-level component architecture. The exact deployed services and versions will be confirmed for the final report.

## 4.2 Tenant-Resolution and Data-Access Design

Tenant resolution is performed in the backend request lifecycle. Tenant-facing API requests include a tenant slug in the `X-Tenant-Slug` header. The `ResolveTenant` middleware looks up an active tenant and stores it in the request-scoped tenant context. Platform API routes use a platform context instead. Public registration, tenant discovery, and selected configuration endpoints are explicitly exempted from normal tenant resolution.

Tenant-owned models use a shared `BelongsToTenant` concern. The concern applies a global tenant scope to queries and fills a missing `tenant_id` from the current context when a tenant-owned record is created. If a web request attempts to create a tenant-owned record without a tenant context, the application raises an error instead of silently assigning an arbitrary tenant. Tenant membership middleware verifies the authenticated user's tenant identifier against the resolved tenant and rejects inactive users.

This design combines request-level context, model-level scoping, and route-level authorization. It is intended to make tenant ownership the default behavior for ordinary tenant operations rather than relying on every controller to remember a separate tenant filter.

![Tenant-scoped request lifecycle](./figures/tenant-request-flow.svg)

**Figure 4.2.** Tenant-scoped request lifecycle for a protected tenant API operation. Public and platform routes use their own context rules.

## 4.3 Role and Access Design

The system distinguishes a platform context from a tenant context. Platform administrators do not belong to a canteen tenant and are authorized through platform-specific routes. Tenant administrators and members must belong to the tenant resolved for the request. Roles and tenant membership are checked separately so that a user cannot gain access merely by knowing a tenant slug or a record identifier.

| Request context | Example user | Scope of data access |
|---|---|---|
| Public | Unauthenticated visitor | Explicitly public tenant discovery, registration, and selected static/configuration resources |
| Platform | Platform administrator | Platform management functions and explicitly selected cross-tenant administration |
| Tenant administration | Tenant administrator | Administrative records belonging to the resolved tenant |
| Tenant member | Member | Member-owned records and tenant resources exposed to members |

Subscription middleware is applied to selected tenant operations. The middleware checks the current tenant's latest subscription record and permitted status before allowing those protected requests. Platform operations and public flows follow separate route groups.

![Use-case overview by application role](./figures/use-case-overview.svg)

**Figure 4.3.** Representative use cases associated with the visitor, platform administrator, tenant administrator, and member roles. The diagram summarizes the documented scope and is not an exhaustive route inventory.

## 4.4 Data Model Overview

The Laravel migrations define a relational schema. The following table summarizes principal entities from the application models and migrations; exact columns, keys, and nullable rules will be documented in the final data dictionary.

| Entity | Purpose | Tenant relationship |
|---|---|---|
| Tenant | Represents a canteen workspace and its service status | Root tenant record |
| User | Represents a platform administrator, tenant administrator, or member | Tenant users carry a tenant identifier; platform administrators are platform-scoped |
| SubscriptionPlan | Defines an available SaaS plan | Platform-managed |
| TenantSubscription | Associates a plan and billing period with a tenant | Belongs to one tenant |
| SubscriptionPayment | Stores a tenant subscription payment transaction | Belongs to one tenant and subscription |
| AdminProfile | Stores tenant administration/profile details | Tenant-owned |
| DailyMealItem | Stores weekday meal-menu information | Tenant-owned |
| MealRate | Stores meal-rate configuration | Tenant-owned |
| OrderMeal | Stores meal quantities and order details | Tenant-owned and associated with a member |
| Payment | Stores member payment records | Tenant-owned and associated with a member |
| MonthlyStatement | Stores or presents period-based member statement information | Tenant-owned and associated with a member/period |
| DailyBazarCost | Stores dated operating expenses | Tenant-owned |
| DeliveryPartner | Stores tenant delivery-partner details | Tenant-owned |
| Notification / NotificationDetail | Stores notification content and recipient/read details | Tenant-scoped or user-associated |
| SupportConversation / SupportMessage | Stores support and chat conversations and messages | Associated with the tenant or platform conversation context |
| PlatformIntegrationSetting | Stores platform-managed integration configuration | Platform-scoped |
| AssistantActionAudit | Records metadata for confirmed assistant-assisted actions | Tenant-scoped where applicable |

![Conceptual entity relationship diagram](./figures/conceptual-erd.svg)

**Figure 4.4.** Conceptual entity relationships for tenant, subscription, and canteen operations. Associations are shown at a high level; this is not a physical foreign-key diagram.

The tenant conversion migration creates a `tenants` table, adds tenant identifiers to legacy operational tables, backfills existing records into an initial tenant, and revises selected uniqueness constraints to include tenant identity. This allows values such as usernames or meal days to be unique within the appropriate tenant rather than requiring uniqueness across every canteen.

## 4.5 API and Frontend Route Design

The Next.js frontend includes separate route families for platform pages and tenant workspaces. Tenant routes are rooted under `/t/{tenant-slug}`. The frontend proxy checks the NextAuth session and expected role for protected route families. Backend API operations remain independently protected by Laravel authentication and authorization middleware.

Laravel API routes are grouped by access context. Public routes cover selected registration and discovery flows. Platform routes require an authenticated platform administrator. Tenant/member routes combine authentication with tenant membership and role checks. Some groups additionally apply subscription and resource-ownership middleware.

This layered design means the frontend route guard improves navigation and user experience, but it does not replace backend authorization. API requests can be sent independently of the visible frontend, so the backend must repeat the relevant checks.

## 4.6 AI Assistant Data Flow and Safety Boundaries

The assistant architecture separates language interpretation from application authority:

1. The authenticated frontend sends a user message to a role-specific Laravel assistant endpoint.
2. Laravel derives the panel and tenant scope from the authenticated request rather than trusting identifiers supplied by the model.
3. The backend prepares only the permitted context for the configured n8n webhook.
4. The workflow asks Gemini to interpret the request and return the agreed response shape.
5. Laravel validates the response against allowed response types and business rules.
6. For a state-changing operation, the application stores a short-lived draft and presents an exact preview.
7. An authorized user explicitly confirms the draft.
8. Laravel rechecks current values, permissions, and tenant scope before applying the mutation and recording the audit information.

The AI workflow does not directly access the database or perform application mutations. Sensitive identifiers and protected operational records are not treated as model instructions. This boundary supports a fail-closed approach: malformed or unsupported assistant output must not be interpreted as a successful operation.

## 4.7 Design Rationale

The architecture uses a shared service with logical tenant isolation rather than a separate application installation for each canteen. This centralizes deployment and platform administration while requiring careful tenant-context enforcement. A Laravel API separates server-side business rules from the frontend. The frontend's separate route families reflect the system's three principal roles. Draft-and-confirm interactions make assistant-supported changes reviewable instead of allowing an AI response to directly mutate operational records.

These choices align with the project's core requirements: multiple canteens, different user privileges, recurring operational data, and optional external integrations. Their effectiveness is evaluated through the tests and evidence documented in Chapter 6.

## 4.8 Chapter Summary

This chapter described the component architecture, tenant-resolution model, authorization layers, main data entities, route organization, and AI workflow. Chapter 5 will map these design elements to concrete application modules and include the captured interface evidence.

# Chapter 5: Implementation

## 5.1 Technology Stack

The repository separates the Laravel backend and Next.js frontend into distinct directories. The dependency manifests specify the principal framework versions and runtime requirements below.

| Layer | Technology | Use in the project |
|---|---|---|
| Backend language | PHP 8.2 or later | Server-side application and API |
| Backend framework | Laravel 12 | Routing, middleware, models, validation, and application services |
| API authentication | Laravel Sanctum 4 | Authenticated API requests and token management |
| Frontend framework | Next.js 16 | Web application routes, server-side application framework, and API proxy |
| UI library | React 19 | Interactive frontend components |
| Frontend language | TypeScript and JavaScript | Typed and existing client-side modules |
| Data layer | Relational database with Laravel migrations | Persistent tenant and operational records |
| Payment integration | SSLCommerz | Online member and subscription payment flows |
| Assistant integration | n8n and Gemini | Language understanding for selected assistant interactions |
| Realtime/push integrations | Pusher and browser push APIs | Optional live updates and browser notifications |

The test configuration uses SQLite in-memory databases so automated tests do not depend on the local development database. The production database engine and version must be confirmed from the deployment configuration before final submission; secrets and private environment values are intentionally excluded from this report.

## 5.2 Backend Implementation

The Laravel backend groups functionality into route families and application modules:

- **Authentication and onboarding:** login, tenant registration, member registration, one-time verification, password recovery, and two-factor authentication.
- **Tenant administration:** tenant lifecycle, member management, canteen profile, meal menus, rates, and subscription access.
- **Meal operations:** member meal orders, administrative order management, meal history, and date-based reports.
- **Financial records:** member payments, monthly statements, subscription payment callbacks, and daily bazar costs.
- **Communication:** notifications, browser push subscriptions, support conversations, and persisted chat messages.
- **Delivery:** tenant delivery settings, delivery partner records, order assignment, and delivery charge handling.
- **Platform administration:** tenant and plan management, selected tenant user actions, platform notices, integration configuration, and support.
- **AI assistance:** role-specific assistant endpoints, validated report/action drafts, explicit confirmations, and action audit records.

Tenant-sensitive controllers use the active tenant context and tenant-aware models. Middleware checks authentication, role, membership, account status, resource ownership, and subscription eligibility according to the route group. The implementation therefore places the primary enforcement logic in the API rather than relying solely on frontend visibility.

## 5.3 Frontend Implementation

The Next.js frontend organizes pages into platform and tenant route families. Platform administration is rooted at `/platform`. Tenant workspaces use `/t/{tenant-slug}` and present administrator or member experiences according to the authenticated session. Login, signup, and recovery pages are available through public routes. A Next.js proxy checks the expected role and tenant association before allowing access to protected route families.

The frontend includes reusable authentication components and separate platform components. Older page modules remain in the repository for the tenant workspace's existing interface. Public-page figures show unauthenticated screens; member-workspace screenshots are marked as fixture-backed demo previews and should not be read as real tenant records.

### Public Landing Page

![Smart CanteenAI public landing page](./screenshots/public-landing.png)

**Figure 5.1.** Public landing page in the local development environment. The page introduces workspace creation and member login.

### Member Login

![Smart CanteenAI member login page](./screenshots/member-login.png)

**Figure 5.2.** Member login screen, captured without entering credentials or displaying member records.

### Platform Administrator Login

![Smart CanteenAI platform administrator login page](./screenshots/platform-login.png)

**Figure 5.3.** Platform administrator login screen. The page provides a separate platform authentication route and password-recovery entry point.

### Platform Password Recovery

![Smart CanteenAI platform password recovery page](./screenshots/platform-password-recovery.png)

**Figure 5.4.** Platform password-recovery entry screen. It requests the configured platform administrator email before beginning verification.

### Tenant Workspace Registration

![Smart CanteenAI tenant signup page](./screenshots/tenant-signup.png)

**Figure 5.5.** Tenant registration form. The form collects initial canteen and administrator details before the email-verification step.

The following authenticated workspace captures use the development-only member demo and fictional, browser-intercepted sample responses. The fixtures were not written to a database and do not represent real members, orders, payments, or canteen records. The demo-preview banner remains visible in each capture; the screens document interface structure rather than live backend behavior.

### Member Dashboard

![Member dashboard with illustrative sample values](./screenshots/member-dashboard-sample-preview.png)

**Figure 5.6.** Member dashboard populated with non-persisted illustrative values for meals, balances, recent orders, payments, and a monthly statement.

### Member Meal Orders

![Member meal orders with an illustrative sample order](./screenshots/member-meal-orders-sample-preview.png)

**Figure 5.7.** Member meal-order page with a fictional order row. No order was submitted or saved during capture.

### Member Meal Schedule

![Member weekly meal schedule with illustrative menu values](./screenshots/member-meal-schedule-sample-preview.png)

**Figure 5.8.** Member meal-schedule page with illustrative weekly menu and rate values supplied only for the screenshot.

### Business-Style Order Invoice

![Business-style meal order invoice preview](./order-invoice-preview.png)

**Figure 5.9.** Generated order invoice preview using fictional sample details. It illustrates the member-facing print layout and is not evidence of a completed payment.

## 5.4 Multi-Tenant Data Handling

The tenant conversion migration preserves existing canteen data by creating an initial tenant and assigning legacy user and operational records to it. It then introduces tenant-aware uniqueness rules for selected business keys. New tenant-owned records inherit the current tenant identifier when created under a valid tenant context.

For tenant-facing API operations, the frontend supplies the tenant slug and Laravel resolves it to an active tenant. The user must belong to that tenant and have an allowed role. Tenant scopes then constrain model queries. Platform administration uses a separate context and route group, making cross-tenant operations explicit rather than an accidental consequence of an unscoped query.

## 5.5 Meal, Payment, and Subscription Workflows

The meal subsystem represents weekly meal-menu settings, meal rates, member orders, and order history. The backend validates order quantities and business dates, while administrative endpoints support authorized review and updates. Where the application exposes member changes to an order, the backend enforces the applicable edit window.

Payment functionality includes tenant-scoped member payment records, member-facing history and statement views, and SSLCommerz callbacks. Payment callbacks are validated on the backend before payment or statement state is updated. Subscription checkout is a separate flow that associates a tenant, plan, subscription, and payment transaction. Protected tenant operations check the tenant's subscription state.

Daily bazar costs are stored as dated tenant records. The expense module supports editing and archived-record handling so that reports can distinguish active costs from archived entries.

## 5.6 Communication and Delivery Workflows

Notifications are stored in the application and linked to their intended recipients. Browser push is an optional delivery channel, not the only copy of a notification. Support messages are persisted by Laravel and organized into conversations. Pusher can be used to publish private-channel events for realtime updates; when realtime credentials are not configured, persisted messages remain available through ordinary API retrieval.

The delivery module stores tenant-level delivery settings and delivery-partner data. It supports administrator-controlled partner status, assignment, and charge handling. Historical associations are retained when a partner is deactivated rather than treating deactivation as deletion of prior operational records.

## 5.7 AI Assistant Workflow

The assistant implementation follows an API-mediated pattern. Role-specific Laravel endpoints prepare allowed context and call the configured n8n webhook. The workflow returns a constrained JSON response. Laravel validates the response before presenting an answer or draft to the frontend.

The assistant supports selected information requests and operational drafts. Examples include member reports, tenant announcements, meal-setting updates, delivery changes, bazar-cost changes, and selected platform notices or tenant status changes. The set of supported actions is restricted by role and endpoint. Sensitive action targets and recipient selections are resolved by the authenticated application flow rather than delegated to model output.

Every supported mutation uses a preview-and-confirm flow. Laravel validates the draft, applies a time limit, checks that the current state has not changed unexpectedly, and records the confirmed action. The AI workflow does not query the application database or perform direct mutations.

## 5.8 Account Security and Recovery

Tenant and member accounts use role-specific authentication and verification flows. Public signup flows collect the required account details and verify the submitted email before completing the applicable registration step. Tenant users can enable authenticator-based two-factor authentication. The backend stores the two-factor secret in encrypted form and requires a valid code when the account has two-factor authentication enabled.

Platform administrator recovery is separated from tenant password recovery. The recovery flow sends a verification code to the configured platform administrator email, verifies the code, and permits a password reset only for that platform account. The backend throttles password-reset endpoints and revokes existing API tokens after a successful reset. This prevents a platform recovery request from acting as a general tenant-user password reset.

## 5.9 Validation and Error Handling

Validation is applied at the API boundary for user-supplied values and assistant-produced drafts. Examples include:

- checking role-appropriate credentials and account status during login;
- limiting OTP verification attempts and rejecting expired codes;
- validating meal quantities, dates, and ordering eligibility;
- rejecting unsupported report types and date ranges;
- validating subscription and payment callback fields before updating a transaction;
- validating external service URLs before saving integration settings; and
- validating the proposed action and current record state before confirming a draft.

The backend returns errors for invalid or unauthorized requests instead of treating them as successful operations. The frontend displays validation feedback and should preserve entered form values where appropriate. Exact error-message examples will be included in the user guide after screenshots of each flow are complete.

## 5.10 Data Privacy and Integration Boundaries

Integration credentials are stored outside the source code and are not included in this report. Platform integration secrets are encrypted before persistence and are not returned in ordinary frontend configuration responses. The assistant integration follows data minimization rules described in the project documentation: it receives only the context required for a supported interaction, and personal or transaction details are redacted or excluded where possible.

Payment and subscription status changes are verified by the backend. The browser does not act as the source of truth for successful payment callbacks. Optional realtime events are used for notifications about persisted changes; the database remains the source of truth for chat and operational records.

## 5.11 Implementation Evidence and Limitations

The public screenshots document pages that can be inspected without a user account. The member workspace screenshots use fictional values intercepted in the browser because the local API service is unavailable; they are not database-backed evidence and do not demonstrate successful persistence. No real credentials, payment details, or member records are shown. Final authenticated evidence should be recaptured from a sanitized test tenant once the API is available.

# Chapter 6: Testing and Evaluation

## 6.1 Testing Approach

The backend test suite contains Laravel unit and feature tests. Feature tests exercise HTTP routes, authorization boundaries, data ownership, workflow validation, and integration behavior using the test environment declared in `phpunit.xml`. The test database is SQLite in memory. This isolates automated test records from the local development database.

The frontend TypeScript check verifies that the frontend source passes the configured compiler checks. A local browser review covered the public landing and login screens and the member workspace presentation. Workspace screenshots use non-persisted browser fixtures because the local API service was unavailable; they are not end-to-end backend test results.

## 6.2 Automated Test Results

| Validation | Environment/command | Result |
|---|---|---|
| Backend automated suite | `php artisan test`; SQLite in-memory test database | **137 tests passed; 1,180 assertions; 39.87 seconds** |
| Frontend type check | `npm run typecheck` | **Passed** |
| Local browser interface review | Local Next.js development server | Public pages and member workspace screens rendered; workspace screenshots used non-persisted illustrative fixtures |

The backend test run included cases for authentication, tenant registration, role access, tenant boundaries, meal-order dates, payments, subscription checkout, plan administration, notifications, support chat, delivery, and AI-assisted workflows. Test results establish the behavior covered by those automated cases; they do not prove the absence of all defects or substitute for production monitoring.

## 6.3 Representative Test Coverage

| Test area | Example behavior verified |
|---|---|
| Authentication | Invalid or absent credentials are rejected; role-specific tokens cannot access unrelated privileged routes |
| Tenant isolation | Tenant records and assistant reports are constrained to the selected tenant |
| Account status | Inactive tenant users are denied protected access; selected status changes revoke tokens |
| Meal ordering | Date/quantity rules and member edit/cancel boundaries are checked |
| Payment | Invalid or incomplete callbacks do not incorrectly complete a payment; valid callbacks update state once |
| Subscriptions | Checkout, plan restrictions, and callback handling are tested |
| Notifications and support | Ownership, recipient scope, unread counts, message editing/deletion, and private-channel access are tested |
| Assistant actions | Draft validation, preview confirmation, stale/expired draft rejection, tenant scoping, and audit behavior are tested |
| Integrations | Configuration validation and secret handling are covered without exposing saved secrets in public responses |

## 6.4 Evaluation Limits

The recorded test run did not measure production throughput, response latency under load, browser accessibility scores, or long-term availability. The browser review did not exercise complete authenticated workflows against a live backend; member screenshots use illustrative browser fixtures only. Payment-gateway tests use controlled test behavior and do not establish that production gateway credentials or account settings are active. Optional AI, push, and realtime integrations require valid deployment configuration for end-to-end testing.

Before final submission, the evaluation should be extended with screenshots from each role, a documented test matrix for the main workflows, target-device/browser checks, and any performance or usability measures required by the department. If these measures are not performed, the report will state that limitation explicitly.

# Chapter 7: Conclusion and Future Work

## 7.1 Conclusion

Smart CanteenAI brings canteen administration, meal ordering, member records, payment and statement views, operating costs, notifications, support conversations, delivery operations, and subscription administration into a multi-tenant web application. Its architecture separates platform administration from tenant operations and member access. Tenant resolution, model-level scoping, role checks, membership validation, and subscription middleware work together to protect tenant-owned functionality.

The project also demonstrates an AI-assisted interaction model in which the assistant may interpret requests and prepare selected drafts, while the Laravel application remains responsible for authorization, validation, confirmation, and persistence. Automated testing currently verifies a range of authentication, tenant, meal, payment, subscription, communication, and assistant workflows. Final conclusions about deployment quality, usability, and performance must be based on additional evaluation evidence.

## 7.2 Future Work

Potential future improvements include:

1. Conduct usability testing with representative canteen administrators and members.
2. Measure response time and behavior under realistic concurrent use.
3. Expand automated browser tests for responsive layouts and complete role-specific workflows.
4. Add dashboards and exports for additional operational and financial reporting needs.
5. Improve accessibility evaluation and document supported assistive-technology behavior.
6. Add deployment monitoring, backup/restore drills, and operational incident procedures.
7. Expand AI evaluation with a documented set of multilingual prompts, refusal cases, and action-draft validation cases.
8. Consider native mobile applications only if user research demonstrates a need beyond the responsive web application.

## 7.3 Closing Statement

The current implementation establishes a foundation for managing multiple canteens through a shared service while retaining tenant-specific data boundaries. The next steps are to complete the institution-specific front matter, add authenticated screenshots from a sanitized environment, verify production configuration, and finalize the evaluation and formatting according to the university's requirements.

## Abbreviations

| Abbreviation | Meaning |
|---|---|
| API | Application Programming Interface |
| AI | Artificial Intelligence |
| BDT | Bangladeshi Taka |
| JSON | JavaScript Object Notation |
| OTP | One-Time Password |
| SaaS | Software as a Service |
| SPA | Single-Page Application |
| UI | User Interface |
| UX | User Experience |

## References

1. Microsoft, “Architect Multitenant Solutions on Azure,” *Azure Architecture Center*, updated April 17, 2025. Available: https://learn.microsoft.com/en-us/azure/architecture/guide/multitenant/overview. Accessed: December 6, 2026.
2. Laravel, “Laravel Sanctum,” *Laravel 12.x Documentation*. Available: https://laravel.com/docs/12.x/sanctum. Accessed: December 6, 2026.
3. Vercel, “App Router,” *Next.js Documentation*. Available: https://nextjs.org/docs/app. Accessed: December 6, 2026.
4. OWASP Foundation, “Authorization Cheat Sheet,” *OWASP Cheat Sheet Series*. Available: https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html. Accessed: December 6, 2026.
5. n8n, “Webhook node,” *n8n Documentation*. Available: https://docs.n8n.io/integrations/builtin/core-nodes/n8n-nodes-base.webhook/. Accessed: December 6, 2026.
6. Google, “Structured outputs,” *Gemini API Documentation*. Available: https://ai.google.dev/gemini-api/docs/structured-output. Accessed: December 6, 2026.

## Appendix A: Role-Based User Guide

This appendix provides a preliminary user guide based on the implemented route groups and public screens. Labels and menu sequences will be updated after authenticated dashboard screenshots are captured from a sanitized tenant.

### A.1 Visitor and Tenant Applicant

1. Open the public Smart CanteenAI landing page.
2. Select the workspace creation option.
3. Enter the canteen name and initial administrator details.
4. Continue to email verification and complete the verification step.
5. After registration, use the generated tenant workspace route and the tenant-administrator credentials to access the workspace.

The registration form should be completed using an email address the applicant can access. The report must not include passwords, one-time codes, or live verification links.

### A.2 Platform Administrator

1. Open `/platform/login`.
2. Enter the configured platform administrator email and password.
3. For password recovery, open `/platform/forgot-password`, request a verification code, verify it, and set a new password.
4. Use platform management pages to view tenants and subscription plans.
5. Use platform notifications and support pages to handle platform-level communication.
6. Configure optional integrations only through the platform settings interface and only with authorized credentials.

Platform-level actions that affect a tenant should be reviewed against the displayed target and current status before confirmation. The platform administrator account is not a tenant member account.

### A.3 Tenant Administrator

1. Open the tenant administrator sign-in route for the workspace.
2. Authenticate with the administrator account and select the correct canteen if the credentials are associated with more than one tenant.
3. Review the tenant profile, active subscription, and member list.
4. Configure meal schedules and meal rates before accepting orders.
5. Review meal orders by service date and manage delivery details where applicable.
6. Record payments and daily costs using the relevant administration pages.
7. Use notifications and support conversations for communication.
8. Use the assistant only for supported tasks. Review the complete preview and confirm explicitly before applying a proposed change.

An administrator should verify the tenant name or workspace route before making changes, particularly when the same account has access to multiple canteens.

### A.4 Member

1. Open the member login page and submit the account credentials.
2. Select the correct canteen when the account belongs to more than one workspace.
3. Review the meal schedule and rate information for the relevant date.
4. Submit a meal order with valid quantities and any required parcel or delivery details.
5. Review meal history, payment information, and available monthly statements.
6. Read notifications and use the support conversation when assistance is needed.
7. Use the AI assistant for supported information requests, and verify any generated draft before confirming an eligible action.

Members should not share passwords or verification codes in chat or assistant messages. They should contact the canteen administrator if their account appears inactive or a displayed record appears incorrect.

### A.5 Using Assistant-Drafted Actions Safely

The assistant is not a substitute for checking a change. The recommended workflow is:

1. State the task clearly, including the relevant date or setting where needed.
2. Answer any clarification request before proceeding.
3. Check the preview: action type, target, affected values, and any date range.
4. Cancel the draft if any detail is incorrect or uncertain.
5. Confirm only when the preview matches the intended change.
6. Verify the resulting page or record after the application reports success.

An assistant response that only explains an action does not mean that the action has been applied. The user must rely on the application's confirmation result and persisted record.

## Appendix B: Core Data Dictionary

This summary describes principal fields and scopes identified in the project models and migrations. It is not a substitute for the complete generated schema; exact nullability, indexes, and foreign-key rules will be added from the final database migration set.

| Entity | Representative attributes | Scope/notes |
|---|---|---|
| Tenant | `id`, `name`, `slug`, `status`, timestamps | One row per canteen workspace; slug is used to resolve tenant context |
| User | `id`, `tenant_id`, `name`, `username`, `email`, `phone`, `token_no`, `role`, `status`, `password` | Tenant users belong to a tenant; platform administrator records are tenantless |
| SubscriptionPlan | `id`, `name`, `slug`, `price`, `currency`, `interval`, `trial_days`, `max_members`, `features`, `active` | Platform-managed catalogue of available plans |
| TenantSubscription | `tenant_id`, `plan_id`, `status`, start/current-period/trial/cancellation dates, `gateway` | Associates a tenant with a plan and billing state |
| SubscriptionPayment | `tenant_id`, `subscription_id`, `plan_id`, `amount`, `currency`, `transaction_id`, `status`, gateway and period dates | Tracks subscription-payment transactions |
| DailyMealItem | `tenant_id`, `day`, `lunch_item`, `dinner_item` | Tenant-specific weekday meal configuration |
| MealRate | `tenant_id` and configured meal-rate fields | Tenant-specific pricing and ordering settings |
| OrderMeal | `tenant_id`, `user_id`, `token_no`, lunch/dinner quantities and amounts, `meal_given_date`, `delivery_charge`, parcel/status/notes fields | Meal request associated with a member and service date |
| Payment | `tenant_id`, year/month, member name/token/email/phone, amount, transaction/status/currency, payment date/time | Tenant-scoped payment record; member-facing access is restricted |
| MonthlyStatement | `tenant_id`, member token, year/month, meal/payment totals and related statement fields | Period-based summary associated with a tenant and member |
| DailyBazarCost | `tenant_id`, date, cost description/name, amount, archive state | Tenant-scoped dated operating cost |
| DeliveryPartner | `tenant_id`, partner details, status | Tenant-scoped partner information; deactivation preserves history |
| Notification | `tenant_id`, author, title/body, creation date/time | Notification content |
| NotificationDetail | `tenant_id`, notification, recipient, read status | Recipient-specific notification state |
| SupportConversation | tenant/platform context, participants, conversation status/type | Groups related support messages |
| SupportMessage | conversation, sender, content, timestamps and deletion state | Persisted message within an authorized conversation |
| AssistantActionAudit | action metadata and confirmation details | Records confirmed assistant-assisted actions; sensitive content is not duplicated unnecessarily |

## Appendix C: Representative Automated Test Matrix

The following cases are representative examples from the complete automated run. Each listed scenario passed in the December 6, 2026 test execution. Test methods use isolated fixtures and an in-memory SQLite database.

| ID | Test scenario | Expected result | Run result |
|---|---|---|---|
| TC-01 | Request a private endpoint without a valid user/admin token | Request is denied | Passed |
| TC-02 | Use a valid token for an inactive tenant member | Access is denied | Passed |
| TC-03 | Authenticate with credentials matching multiple tenants | Only eligible workspaces are returned for selection | Passed |
| TC-04 | Attempt to read another member's profile | Access is denied | Passed |
| TC-05 | Authenticate as a platform administrator without tenant context | Platform route is accessible only for a valid platform identity | Passed |
| TC-06 | Submit incorrect tenant signup verification codes repeatedly | Attempts are limited and invalid codes are rejected | Passed |
| TC-07 | Complete member signup verification | A member is created in the expected initial status | Passed |
| TC-08 | Submit an order for a future service date | Valid order is stored | Passed |
| TC-09 | Edit or cancel a member order on an allowed day | Operation succeeds within the configured boundary | Passed |
| TC-10 | Attempt to edit a member order on the meal date | Operation is rejected | Passed |
| TC-11 | Update a member's status as a tenant administrator | Tokens are revoked when access is suspended | Passed |
| TC-12 | Submit an incomplete or invalid payment callback | Payment is not marked complete | Passed |
| TC-13 | Process a valid payment callback more than once | State is updated idempotently | Passed |
| TC-14 | Complete a valid subscription callback | Subscription is activated once | Passed |
| TC-15 | Attempt to delete a plan linked to subscription/payment history | Deletion is blocked | Passed |
| TC-16 | Retrieve a member report | Report includes only the authenticated member's data | Passed |
| TC-17 | Request an unsupported report or excessive date range | Validation rejects the request | Passed |
| TC-18 | Request assistant information as a member | Assistant uses the member endpoint and does not receive identity data | Passed |
| TC-19 | Return an invalid assistant order draft | Draft is rejected | Passed |
| TC-20 | Confirm a tenant announcement draft | Action is previewed, confirmed, and audited | Passed |
| TC-21 | Confirm an expired assistant draft | Operation is rejected and draft content is discarded | Passed |
| TC-22 | Create or update a delivery partner through an assistant draft | Preview, confirmation, tenant scoping, and audit are enforced | Passed |
| TC-23 | Attempt to view or modify another user's notification | Ownership checks deny the request | Passed |
| TC-24 | Exchange support messages across member/admin roles | Messages persist and private channels are scoped | Passed |
| TC-25 | Subscribe to browser push with an invalid endpoint | Validation rejects the endpoint | Passed |
| TC-26 | Save an integration secret | Secret is encrypted and not returned in ordinary responses | Passed |

The full test runner reported 137 passing tests and 1,180 assertions. This matrix is intentionally representative and does not reproduce every test method.

## Appendix D: Final Submission Items to Confirm

The following placeholders and evidence should be completed before producing the final submission copy:

- official title and project type required by the department;
- student names, IDs, program, department, university, supervisor, and submission date;
- approved document template and page-layout rules;
- required citation style and any mandatory number of references;
- authenticated screenshots from platform-admin, tenant-admin, and member workflows;
- final production/deployment environment and database version;
- any test evidence not covered by the automated suite, including usability or performance measures;
- final spelling, figure/table numbering, contents page, and reference formatting; and
- the final Word/PDF export, checked for page count, image readability, and broken cross-references.

---

## Project Facts to Verify Before Final Publication

- Confirm the official project title and spelling of the product name.
- Add student, department, university, supervisor, and submission details.
- Confirm database engine/version and deployment environment from the actual deployment.
- Capture and label screenshots from the running application.
- Run the final test suite and record exact results.
- Add any required academic references in the department's citation style.
- Apply the university's page layout, typography, and front-matter requirements.

- Confirm the official project title and spelling of the product name.
- Add student, department, university, supervisor, and submission details.
- Confirm database engine/version and deployment environment from the actual deployment.
- Capture and label screenshots from the running application.
- Run the final test suite and record exact results.
- Add verified academic and technical references in the required citation style.
- Apply the university's page layout, typography, and front-matter requirements.
