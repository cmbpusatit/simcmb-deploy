# CMB IT Incident Priority Matrix

## Figure 1: Priority Determination Matrix

```
                    IMPACT
                Low    Medium    High    Critical
SEVERITY    
Critical    |  HIGH  |  HIGH  | URGENT | URGENT |
High        | MEDIUM |  HIGH  |  HIGH  | URGENT |
Medium      |  LOW   | MEDIUM | MEDIUM |  HIGH  |
Low         |  LOW   |  LOW   | MEDIUM | MEDIUM |
```

## Severity Definitions

**Critical**: Complete system failure affecting all users
- ERP system down across all branches
- Network infrastructure failure
- Database corruption/unavailable

**High**: Major functionality impaired affecting multiple users
- Module-specific failures (accounting, operations)
- Branch-wide connectivity issues
- Security breaches

**Medium**: Partial functionality affected, workarounds available
- Individual user access issues
- Non-critical application errors
- Performance degradation

**Low**: Minor issues with minimal business impact
- Cosmetic interface problems
- Enhancement requests
- Training questions

## Impact Definitions

**Critical**: Affects entire organization (all branches)
- Multi-branch system outage
- Core business process stopped

**High**: Affects single branch or major department
- Branch-specific system failure
- Department-wide access issues

**Medium**: Affects team or group of users
- Division/bidang specific problems
- Shared resource unavailable

**Low**: Affects individual user
- Single user account issues
- Personal workstation problems

## Priority SLA Matrix

| Priority | Response Time | Resolution Time | Escalation |
|----------|---------------|-----------------|------------|
| URGENT   | 15 minutes    | 2 hours         | Immediate  |
| HIGH     | 30 minutes    | 4 hours         | 2 hours    |
| MEDIUM   | 2 hours       | 8 hours         | 4 hours    |
| LOW      | 4 hours       | 24 hours        | 8 hours    |

## Categorization Rules by Division/Branch

**Infrastructure Issues** (Network, Hardware, Security):
- Assigned to: IT Infrastructure Team
- Categories: Hardware, Network, Security, Access

**Application Issues** (ERP, Software, Database):
- Assigned to: IT Application Team  
- Categories: Software, Database, Integration, Reports

**User Support** (Training, Access, General):
- Assigned to: IT Support Team
- Categories: Access, Training, General Support

## Automatic Priority Assignment Logic

```php
function calculatePriority($severity, $impact, $branch, $division) {
    $matrix = [
        'Critical' => ['Low' => 'HIGH', 'Medium' => 'HIGH', 'High' => 'URGENT', 'Critical' => 'URGENT'],
        'High' => ['Low' => 'MEDIUM', 'Medium' => 'HIGH', 'High' => 'HIGH', 'Critical' => 'URGENT'],
        'Medium' => ['Low' => 'LOW', 'Medium' => 'MEDIUM', 'High' => 'MEDIUM', 'Critical' => 'HIGH'],
        'Low' => ['Low' => 'LOW', 'Medium' => 'LOW', 'High' => 'MEDIUM', 'Critical' => 'MEDIUM']
    ];
    
    $basePriority = $matrix[$severity][$impact];
    
    // Branch-specific adjustments
    if ($branch == 'PUSAT' && in_array($basePriority, ['HIGH', 'URGENT'])) {
        return 'URGENT'; // Escalate HQ issues
    }
    
    return $basePriority;
}
```

## Review and Approval Process

1. **Initial Assessment**: Service Desk categorizes based on user report
2. **Head IT Review**: Validates severity/impact within 30 minutes
3. **Priority Assignment**: System calculates priority using matrix
4. **Escalation Trigger**: Automatic escalation if SLA breach imminent
5. **Continuous Monitoring**: Real-time dashboard tracking for all stakeholders

## Figure 2: Incident Escalation Matrix

```
Time-based Escalation Levels:

Level 1: IT Staff/Technician (0-2 hours)
├── Initial response and diagnosis
├── Knowledge base search
└── Basic troubleshooting

Level 2: IT Supervisor/Senior Technician (2-4 hours)
├── Advanced diagnosis
├── Cross-functional coordination
└── Resource allocation

Level 3: Head IT/IT Manager (4+ hours or Critical incidents)
├── Strategic decision making
├── Vendor escalation
└── Business impact assessment

Level 4: IT Director/CTO (Business Critical + SLA breach)
├── Executive intervention
├── External vendor engagement
└── Business continuity planning
```

## Escalation Triggers

| Priority | Level 1 → 2 | Level 2 → 3 | Level 3 → 4 |
|----------|-------------|-------------|-------------|
| URGENT   | 30 minutes  | 1 hour      | 2 hours     |
| HIGH     | 2 hours     | 4 hours     | 8 hours     |
| MEDIUM   | 4 hours     | 8 hours     | 16 hours    |
| LOW      | 8 hours     | 24 hours    | 48 hours    |

## Initial Diagnosis Workflow

### Phase 1: Incident Receipt and Routing
1. **Ticket Creation**: User submits via `/erp/php/ticketing/form/`
2. **Auto-Assignment**: System routes to appropriate IT staff based on:
   - Branch location (PUSAT, BINTARO, BANDUNG, etc.)
   - Division/bidang (GA, HC, OPERASIONAL, etc.)
   - Problem category (Hardware, Software, Network, Access)

### Phase 2: Initial Diagnosis by IT Coordinator
```php
// Diagnostic workflow implementation
function performInitialDiagnosis($ticket_id) {
    // 1. Gather symptoms
    $symptoms = collectSymptoms($ticket_id);
    
    // 2. Search knowledge base
    $knownSolutions = searchKnowledgeBase($symptoms);
    
    // 3. Run diagnostic scripts
    $diagnosticResults = runDiagnosticScripts($symptoms);
    
    // 4. Determine resolution path
    if ($knownSolutions) {
        return attemptResolution($ticket_id, $knownSolutions);
    } else {
        return escalateToSpecialist($ticket_id, $diagnosticResults);
    }
}
```

### Phase 3: Knowledge Base Search and Resolution
**IT Technicians utilize:**
- Historical ticket database (log_ticket_it)
- Common problem-solution pairs
- Diagnostic scripts library
- Vendor documentation

**Resolution Criteria:**
- Problem identified and solution applied
- User confirmation of fix
- System functionality restored
- Documentation updated

## Escalation Decision Tree

```
Incident Received
├── Can resolve in < 30 minutes? 
│   ├── YES → Apply solution → Close ticket
│   └── NO → Continue diagnosis
├── Known error with documented solution?
│   ├── YES → Apply solution → Test → Close
│   └── NO → Escalate to Level 2
├── Requires specialized knowledge?
│   ├── YES → Escalate to appropriate specialist
│   └── NO → Continue troubleshooting
└── SLA breach imminent?
    ├── YES → Immediate escalation
    └── NO → Follow standard process
```

## Roles and Responsibilities

**IT Coordinator (Service Desk Coordinator)**:
- Initial incident triage and categorization
- Knowledge base search and basic resolution
- Escalation decision making
- User communication and updates

**IT Technicians**:
- Detailed technical diagnosis
- Solution implementation
- Testing and validation
- Documentation updates

**IT Supervisor/Senior Technician**:
- Complex problem resolution
- Resource coordination
- Quality assurance
- Process improvement

**Head IT/IT Manager**:
- Strategic incident management
- SLA compliance oversight
- Vendor relationship management
- Business impact assessment

## Incident Closure Process

### Pre-Closure Verification Checklist

The **ERP Ticketing SIM** should check that the incident is fully resolved and that the users are satisfied and willing to agree the incident can be closed. If the knowledge base is referred to provide the solution, knowledge base reference no. could be tagged at the resolution comment.

```php
// Incident closure workflow
function initiateIncidentClosure($ticket_id) {
    // 1. Verify resolution with user
    $userConfirmation = getUserConfirmation($ticket_id);
    
    // 2. Check closure categorization
    $closureCategory = validateClosureCategory($ticket_id);
    
    // 3. Conduct satisfaction survey (for selected incidents)
    $satisfactionScore = conductSatisfactionSurvey($ticket_id);
    
    // 4. Complete documentation
    $documentationComplete = validateDocumentation($ticket_id);
    
    // 5. Determine closure authority
    $closureAuthority = determineClosureAuthority($ticket_id);
    
    return processFormualClosure($ticket_id, $closureAuthority);
}
```

### Closure Verification Steps

**1. Closure Categorization**
- Check and confirm that the initial incident categorization was correct
- Update categorization if initially incorrect (Hardware → Software, Network → Access, etc.)
- Seek guidance from resolving IT groups for complex categorization changes
- Update log_ticket_it table with correct closure category

**2. User Satisfaction Survey**
- Conduct callback or email survey for agreed percentage of incidents (minimum 25%)
- Survey elements:
  - Response time satisfaction (1-5 scale)
  - Resolution quality rating (1-5 scale)
  - IT staff professionalism (1-5 scale)
  - Overall experience rating (1-5 scale)
- Store results in customer satisfaction database for trending

**3. Incident Documentation**
- Chase outstanding details from IT technicians
- Ensure Incident Record in log_ticket_it is fully documented:
  - Complete problem description
  - Resolution steps taken
  - Root cause analysis
  - Time spent on resolution
  - Knowledge base references used
- Validate sufficient detail for historical reference

### Formal Closure Authority Matrix

**General Incidents (LOW/MEDIUM Priority):**
- Completed by **Service Desk Administrator (SDA)**
- Standard closure process via ERP Ticketing SIM
- User confirmation required before closure

**Critical Incidents or SLA Violations (HIGH/URGENT Priority):**
- Incident Record shared with all escalation levels:
  - Level 1: IT Staff/Technician (notification)
  - Level 2: IT Supervisor (review)
  - Level 3: Head IT/IT Manager (approval)
  - Level 4: IT Director/CTO (critical incidents only)

### Closure Workflow by Priority

```
LOW/MEDIUM Priority:
User Confirms Resolution → SDA Reviews Documentation → Closure

HIGH Priority:
User Confirms → IT Supervisor Reviews → Head IT Approves → Closure

URGENT/Critical:
User Confirms → Full Escalation Matrix Review → IT Director Approval → Closure
```

### Problem Management Integration

**Ongoing or Recurring Problem Assessment:**
- Determine likelihood of incident recurrence
- Analyze pattern in historical tickets (log_ticket_it)
- Consult with resolver groups for preventive recommendations

**Problem Record Creation Criteria:**
- Incident occurred 3+ times in 30 days
- Root cause indicates systemic issue
- Resolution required significant resources
- User impact was substantial

**Preventive Action Initiation:**
```sql
-- Create problem record for recurring incidents
INSERT INTO problem_management (
    related_ticket_ids,
    problem_description,
    root_cause_analysis,
    preventive_actions,
    priority_level,
    assigned_to,
    created_by,
    created_at
) VALUES (
    'TKT001,TKT045,TKT089',
    'Recurring network connectivity issues in Bandung branch',
    'Aging network equipment causing intermittent failures',
    'Schedule network infrastructure upgrade',
    'HIGH',
    'IT Infrastructure Team',
    'Head IT',
    NOW()
);
```

### Closure Status Transitions

**Standard Flow:**
RESOLVED → User Confirmation → CLOSED

**Quality Assurance Flow:**
RESOLVED → QA Review → User Confirmation → CLOSED

**Escalated Flow:**
RESOLVED → Management Review → User Confirmation → CLOSED

### Post-Closure Activities

**1. Knowledge Base Update:**
- Add new solutions to knowledge repository
- Tag knowledge base reference numbers in resolution comments
- Update diagnostic scripts based on new findings

**2. Trend Analysis:**
- Update incident statistics dashboard
- Analyze closure patterns by branch, division, category
- Generate monthly closure reports for management

**3. Continuous Improvement:**
- Review closure times against SLA targets
- Identify process bottlenecks
- Implement closure process improvements

### Closure Documentation Requirements

**Mandatory Fields for Closure:**
- Resolution description (minimum 50 characters)
- Root cause identification
- Knowledge base reference (if applicable)
- Time spent on resolution
- User satisfaction rating
- Closure category validation
- Preventive action recommendations

**Quality Metrics:**
- Average closure time by priority
- User satisfaction scores
- First-call resolution rate
- Closure accuracy (no reopening within 7 days)