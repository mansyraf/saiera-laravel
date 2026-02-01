# Repair Status Management Implementation

## Overview
Implemented comprehensive repair status management system with four statuses: **active**, **paused**, **completed**, and **abandoned**.

## Status Definitions

### 1. **Active** ✓ (In Process)
- **Meaning**: User is actively in the diagnosis or repair steps workflow
- **Tracking**: 
  - `last_activity` timestamp: Updated on every action
  - `current_step_index`: Tracks current position in repair steps
  - Exactly one active repair per user
- **Rules**:
  - Set when repair is created or resumed
  - Updates last_activity on every page visit/action
  - Can be paused or abandoned
  - Cannot be deleted (only view-only repairs can)

### 2. **Paused** ⏸ (Recoverable)
- **Meaning**: User explicitly clicked "pause" in diagnosis or repair steps page
- **Resumable From**:
  - `diagnosis` stage (if not finished all questions)
  - `repair_steps` stage (if `current_step_index > 0`)
- **Rules**:
  - AI does NOT continue automatically
  - User can only resume with `canResume()` check
  - Shows "Resume" button in repairs index
  - Tracks `last_activity` for reference

### 3. **Completed** ✅ (Finished Cleanly)
- **Meaning**: Diagnosis and repair process ended cleanly when user pressed "end session"
- **Triggers**:
  - `end-session` from diagnosis-result page
  - `next-step` when last step is completed
- **Rules**:
  - Must have `diagnosis_summary` stored (for diagnosis end)
  - Sets `completed_at` timestamp
  - Sets `workflow_stage` to 'summary'
  - Shows outcome block with "Successful" status inferred from `status === 'completed'`
  - View-only (cannot be resumed)
  - Can be viewed via index page

### 4. **Abandoned** ⛔ (No Closure)
- **Meaning**: User walked away without proper closure (clicked "end" in diagnosis or "stop" in repair steps)
- **Triggers**:
  - `stop-repair` from repair-steps page
  - `abandon` route from any active/paused repair
- **Rules**:
  - **Cannot be resumed** - `canResume()` returns false
  - View-only display in history
  - Can only be permanently deleted
  - Shows red "Abandoned" badge in index
  - Marked with warning notification

## Database Changes

### New Migration: `2026_02_01_110000_add_status_management_columns_to_repairs_table.php`

Added three new columns:
```sql
- last_activity (timestamp, nullable)
  Tracks when repair was last accessed/modified
  
- current_step_index (integer, nullable, default 0)
  Tracks position in repair steps for resume capability
  
- diagnosis_summary (json, nullable)
  Stores diagnosis summary when ending diagnosis session
```

### Model Changes: `App\Models\Repair`

**New Fillable Fields**:
- `last_activity`
- `current_step_index`
- `diagnosis_summary` (added to casts as JSON)

**New Helper Methods**:
```php
isActive() -> bool          // Check if status is active
isPaused() -> bool          // Check if status is paused
isCompleted() -> bool       // Check if status is completed
isAbandoned() -> bool       // Check if status is abandoned

canResume() -> bool         // Verify repair can be resumed
updateLastActivity() -> void // Update last_activity timestamp
```

## Controller Changes: `App\Http\Controllers\RepairController`

### Updated Methods

#### `resume(Repair $repair)`
- Validates abandoned repairs cannot be resumed
- Calls `$repair->canResume()` to verify resumability
- Updates `status` to 'active' and `last_activity`
- Redirects to appropriate workflow stage

#### `finish(Repair $repair)`
- Stores diagnosis summary if ending from diagnosis_result
- Sets `status` = 'completed'
- Sets `completed_at` = now()
- Sets `last_activity` = now()
- Sets `workflow_stage` = 'summary'

#### `diagnosis(Repair $repair)`
- Blocks access if `status` === 'completed' or 'abandoned'
- Updates `last_activity` on each access
- Generates diagnosis questions if needed

#### `submitDiagnosis(Request $request, Repair $repair)`
- Validates repair is 'active'
- Updates `last_activity` with each answer submission
- Redirects to diagnosis-result when all questions answered

#### `startRepair(Repair $repair)`
- Validates not 'abandoned' or 'completed'
- Sets 'active' if paused
- Preserves `current_step_index` for resume scenarios
- Sets `last_activity` = now()

#### `repairSteps(Repair $repair)`
- Blocks access if not active
- Updates `current_step_index` on page visit
- Updates `last_activity`

#### `nextStep(Request $request, Repair $repair)`
- Validates repair is 'active'
- Updates both `current_step` and `current_step_index`
- Sets `status` = 'completed' when last step reached
- Updates `last_activity`

### New Methods

#### `pauseRepair(Repair $repair)`
- Only works for 'active' repairs
- Only works from 'diagnosis' or 'repair_steps' workflow stages
- Sets `status` = 'paused'
- Updates `last_activity`
- Returns to index with info message

#### `endSession(Repair $repair)`
- Only works from 'diagnosis_result' workflow stage
- Stores diagnosis summary with issue, confidence, risk, path
- Sets `status` = 'completed'
- Sets `workflow_stage` = 'summary'
- Returns to summary page

#### `stopRepair(Repair $repair)`
- Only works from 'repair_steps' workflow stage
- Sets `status` = 'abandoned' (not recoverable)
- Updates `last_activity`
- Returns to index with warning message

## Route Changes: `routes/web.php`

### New Routes

```php
POST repairs/{repair}/end-session       repairs.end-session
POST repairs/{repair}/stop-repair       repairs.stop-repair
POST repairs/{repair}/pause-repair      repairs.pause-repair
```

### Modified Routes
- All new methods are POST to prevent accidental access

## View Changes

### 1. **repairs/index.blade.php**
- Added "Paused" stats card showing count of paused repairs
- Updated status badge display to include "Paused" badge
- Updated action buttons:
  - Active: "Continue" button
  - Paused: "Resume" button (POST form)
  - Completed/Abandoned: "View" button
  - Active/Paused: "Abandon" button (PUT form)
  - Abandoned: "Delete" button (DELETE form)

### 2. **repairs/diagnosis.blade.php**
- Header action buttons changed from "End Session" link to:
  - "Pause" button (pause-repair route)
  - "End" button (abandon route)
- Added confirmation dialogs for end/abandon

### 3. **repairs/diagnosis-result.blade.php**
- Three action buttons in footer:
  - "Start DIY Repair" (col-md-4)
  - "Pause Session" (col-md-4)
  - "End Session" (col-md-4)
- "End Session" uses `end-session` route (completed status)
- "Pause Session" uses `pause-repair` route

### 4. **repairs/repair-steps.blade.php**
- Header action buttons changed to:
  - "Pause" button (pause-repair route)
  - "Stop" button (stop-repair route)
- Removed pause/stop buttons from step actions
- Only "Next Step" / "Finish Repair" button remains in main flow
- Added confirmation for stop action

### 5. **repairs/repair-summary.blade.php**
- Fixed outcome status inference logic
- Now checks:
  1. If `repair.repair_outcome` is set, use that
  2. Else if `repair.status === 'completed'` OR `workflow_stage === 'summary'`, show 'successful'
  3. Else show 'in_progress'

## Workflow Transitions

### Diagnosis Stage (Active)
```
[Diagnosis Page]
    ├─ Answer Question → [Next Question]
    ├─ All Answered → [Diagnosis Result]
    ├─ Pause → [Paused]
    └─ End → [Abandoned]
```

### Diagnosis Result Stage (Active)
```
[Diagnosis Result Page]
    ├─ Start DIY → [Repair Steps]
    ├─ Pause → [Paused]
    └─ End Session → [Completed]
```

### Repair Steps Stage (Active)
```
[Repair Steps Page]
    ├─ Next Step → [Next Step] or [Completed]
    ├─ Pause → [Paused]
    └─ Stop → [Abandoned]
```

### Paused State (Recoverable)
```
[Repairs Index] - Status: Paused
    └─ Resume → 
        ├─ If diagnosis stage → [Diagnosis Page]
        └─ If repair_steps stage → [Repair Steps Page]
```

### Completed/Abandoned States (View-Only)
```
[Repairs Index]
    └─ View → [Repair Summary]
    
[Abandoned] 
    └─ Can also Delete
```

## Summary View Changes

The repair-summary page now correctly displays outcome based on completion status:
- **Successful**: Shows when `status === 'completed'` or `workflow_stage === 'summary'`
- **In Progress**: Shows if neither condition is met
- **Explicit Outcome**: Shows if `repair_outcome` field is explicitly set

This ensures consistency between the top "Repair Session Completed" header and the "Outcome Status" block.

## Key Features

✅ **Exactly One Active Repair Per User**: Enforced at application level  
✅ **Activity Tracking**: `last_activity` updated on all interactions  
✅ **Resume Capability**: Only from specific stages with `canResume()` logic  
✅ **No Auto-Continuation**: Paused repairs stay paused  
✅ **Clean Completion Path**: Explicit "End Session" creates completed status  
✅ **Abandon Path**: "Stop" creates non-resumable abandoned status  
✅ **View-Only History**: Completed/abandoned repairs are read-only  
✅ **Diagnosis Summary**: Stored when diagnosis session ends  
✅ **Step Tracking**: `current_step_index` enables mid-repair resumption  

## Testing Checklist

- [ ] Create new repair → Sets `active` status
- [ ] Answer diagnosis questions → Updates `last_activity`
- [ ] Pause in diagnosis → Sets `paused` status
- [ ] Resume from paused → Sets `active` + redirects to diagnosis
- [ ] Answer all questions → Goes to diagnosis-result
- [ ] Pause from diagnosis-result → Sets `paused` status
- [ ] End session from diagnosis-result → Sets `completed` status
- [ ] Start DIY repair → Sets `repair_steps` stage
- [ ] Complete repair steps → Sets `completed` status
- [ ] Pause during repair steps → Sets `paused` status
- [ ] Resume from paused repair steps → Restores to correct step
- [ ] Stop repair steps → Sets `abandoned` status
- [ ] Abandoned repair cannot be resumed → Returns error
- [ ] Abandoned repair shows in index with delete option
- [ ] Summary page shows correct outcome status
