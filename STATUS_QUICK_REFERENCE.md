# Repair Status Quick Reference

## Status Legend
- **Active** (Yellow 🟡): Repair in progress
- **Paused** (Blue 🔵): Repair paused, can resume
- **Completed** (Green 🟢): Repair finished cleanly
- **Abandoned** (Red 🔴): Repair stopped without closure, cannot resume

## User Actions by Workflow Stage

### Diagnosis Page (Status: Active)
| Button | Action | Result Status | Outcome |
|--------|--------|---------------|---------|
| Next Question | Submit answer | Active | Move to next question |
| All Answered | Complete diagnosis | Active → Diagnosis Result | Show analysis |
| **Pause** | Pause session | **Paused** | Can resume later |
| **End** | End diagnosis | **Abandoned** | Cannot resume, view-only |

### Diagnosis Result Page (Status: Active)
| Button | Action | Result Status | Outcome |
|--------|--------|---------------|---------|
| Start DIY Repair | Begin repair steps | Active → Repair Steps | Show first step |
| **Pause Session** | Pause here | **Paused** | Can resume later |
| **End Session** | End diagnosis cleanly | **Completed** | Saved with diagnosis summary |

### Repair Steps Page (Status: Active)
| Button | Action | Result Status | Outcome |
|--------|--------|---------------|---------|
| Next Step | Complete step | Active | Move to next step |
| Finish Step (Last) | Complete all steps | **Completed** | Go to summary |
| **Pause** | Pause here | **Paused** | Can resume to this step |
| **Stop** | Stop repair | **Abandoned** | Cannot resume, view-only |

### Repairs Index Page
| Status | Button | Action | Result |
|--------|--------|--------|--------|
| Active | Continue | Resume workflow | Go to current page |
| Paused | Resume | Check `canResume()` | Return to diagnosis/repair steps |
| Completed | View | View summary | Show read-only summary |
| Abandoned | View | View summary | Show read-only summary |
| Abandoned | Delete | Permanent delete | Remove from list |

## Database Columns Updated

```
last_activity       → timestamp (NULL if never paused/resumed)
current_step_index  → int (0-N, tracks position for resume)
diagnosis_summary   → json (stored when diagnosis ends)
```

## Controller Routes

### Status Transitions
| Route | Method | From Status | To Status | Endpoint |
|-------|--------|------------|-----------|----------|
| `repairs.pause-repair` | POST | active | paused | `/repairs/{id}/pause-repair` |
| `repairs.resume` | POST | paused | active | `/repairs/{id}/resume` |
| `repairs.end-session` | POST | active (diagnosis_result) | completed | `/repairs/{id}/end-session` |
| `repairs.stop-repair` | POST | active (repair_steps) | abandoned | `/repairs/{id}/stop-repair` |
| `repairs.abandon` | PUT | active/paused | abandoned | `/repairs/{id}/abandon` |

## Helper Methods in Repair Model

```php
// Status checkers
$repair->isActive()        // bool
$repair->isPaused()        // bool
$repair->isCompleted()     // bool
$repair->isAbandoned()     // bool

// Resume capability
$repair->canResume()       // bool - checks status and workflow_stage

// Activity tracking
$repair->updateLastActivity() // void - sets last_activity = now()
```

## Key Rules

1. **Only 1 Active Repair Per User** ✓
2. **Paused Repairs Can Only Resume From**:
   - Diagnosis (if not all answered)
   - Repair Steps (if current_step_index > 0)
3. **Abandoned Repairs Cannot Resume** ✗
4. **AI Does Not Auto-Continue** - Paused stays paused
5. **Diagnosis Summary Stored** - When diagnosis ends
6. **Activity Tracking** - Updated on every user action

## State Flow Diagram

```
┌─────────┐
│ CREATE  │
└────┬────┘
     │
     ▼
┌─────────────────────────────────────┐
│  ACTIVE                              │
│  (Diagnosis / Repair Steps)          │
│  - last_activity updated             │
│  - current_step_index tracked        │
└────┬────────────────┬────────────────┘
     │                │
  PAUSE            END/STOP
     │                │
     ▼                ▼
┌──────────┐      ┌────────────┐
│  PAUSED  │      │ ABANDONED  │
│ Can      │      │ Cannot     │
│ Resume   │      │ Resume     │
└────┬─────┘      │ View-Only  │
     │             │ Delete OK  │
  RESUME           └────────────┘
     │
     ▼
┌────────────────────────────────────┐
│  ACTIVE (continued)                │
│  - Restore to last position        │
│  - last_activity updated           │
└────┬──────────────────────────────┘
     │
  END SESSION or
  FINISH STEPS
     │
     ▼
┌────────────┐
│ COMPLETED  │
│ View-Only  │
│ Diagnosis  │
│ Summary    │
└────────────┘
```

## Common Scenarios

### Scenario 1: User Diagnoses and Pauses
```
Create Repair (active)
  → Answer Questions (active)
  → Click Pause (paused)
  → Index shows "Resume" button
  → Click Resume (active)
  → Returns to next question
```

### Scenario 2: User Completes Diagnosis and Ends
```
All Questions Answered
  → Shows Diagnosis Result (active)
  → Click "End Session" (completed)
  → Shows Summary (view-only)
  → Cannot resume
```

### Scenario 3: User Starts Repair and Stops
```
Start DIY Repair (active, repair_steps)
  → Show Step 1
  → Click Next Step → Step 2 (current_step_index = 2)
  → Click Pause (paused, current_step_index = 2)
  → Resume later (active) → Returns to Step 2
  → or Click Stop (abandoned, cannot resume)
```

### Scenario 4: User Walks Away
```
In Diagnosis (active)
  → Click "End" (abandoned)
  → Cannot click "Resume"
  → Only "View" available
  → Can "Delete" if desired
```

## Outcome Status in Summary Page

The summary page intelligently shows outcome:

```php
1. If repair.repair_outcome is set:
   → Use that value (explicit outcome)

2. Else if repair.status === 'completed' 
   OR repair.workflow_stage === 'summary':
   → Show 'Successful' (inferred completion)

3. Else:
   → Show 'In Progress' (default)
```

This ensures:
- Header "Repair Session Completed" matches outcome block
- No inconsistency between top and bottom of page
- Completed repairs always show success outcome
