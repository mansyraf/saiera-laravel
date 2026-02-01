# Repair Workflow - Visual Flow Diagram

## Complete User Journey Map

```
┌─────────────────────────────────────────────────────────────────────┐
│                      START: CREATE REPAIR PAGE                      │
│                                                                       │
│  ┌────────────────────────────────────────────────────────────┐    │
│  │ • Select device type (laptop, etc.)                        │    │
│  │ • Enter brand and model                                    │    │
│  │ • Describe problem in detail                               │    │
│  │ • Form validation                                          │    │
│  └────────────────────────────────────────────────────────────┘    │
│                            ↓ [Submit]                               │
│                   Saves repair record                               │
│                   Sends problem to AI                               │
└─────────────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────────────┐
│                   STAGE 1: DIAGNOSIS PAGE 🔍                        │
│                                                                       │
│  ┌────────────────────────────────────────────────────────────┐    │
│  │ Question X of 5                                             │    │
│  │ ████████░░░░░░░░░░░░░░░░ (Progress bar)                   │    │
│  │                                                              │    │
│  │ Device Summary: Laptop - Dell                               │    │
│  │                                                              │    │
│  │ AI Question:                                                │    │
│  │ "When did the problem start?"                               │    │
│  │                                                              │    │
│  │ ○ Today                                                     │    │
│  │ ○ This week                                                 │    │
│  │ ○ This month                                                │    │
│  │ ○ Over a month ago                                          │    │
│  │                                                              │    │
│  │ [Previous] [Next Question] or [Complete Diagnosis]          │    │
│  └────────────────────────────────────────────────────────────┘    │
│                                                                       │
│  Repeats: Question 1 → 2 → 3 → 4 → 5                                │
│  Store answers in: diagnosis_results JSON                            │
└─────────────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────────────┐
│              STAGE 2: DIAGNOSIS RESULT PAGE 📋                      │
│                                                                       │
│  ┌────────────────────────────────────────────────────────────┐    │
│  │ ✓ Most Likely Issue                                        │    │
│  │   "Battery or power delivery issue"                         │    │
│  │                                                              │    │
│  │ Confidence Level: 75% ████████████░░░░░                    │    │
│  │                                                              │    │
│  │ DIY Risk Level: ⚠️ Medium Risk                               │    │
│  │                                                              │    │
│  │ Recommended Path:                                           │    │
│  │ ┌──────────────┐         ┌──────────────┐                  │    │
│  │ │ DIY Repair   │ ✓ Rec. │  Technician  │                  │    │
│  │ └──────────────┘         └──────────────┘                  │    │
│  │                                                              │    │
│  │ Diagnosis Summary: Q&A recap                                │    │
│  │                                                              │    │
│  │ [Start DIY Repair]  [End Session]                           │    │
│  └────────────────────────────────────────────────────────────┘    │
│                                                                       │
│  Stores: likely_issue, confidence_percentage, risk_level,            │
│          recommended_path, workflow_stage='diagnosis_result'         │
└─────────────────────────────────────────────────────────────────────┘
                    ↙                                ↘
           [DIY Repair]                        [End Session]
             ↓                                      ↓
         (Next)                            (Abandon Repair)
             ↓                                      ↓
        STAGE 3                         Repair Index (History)
┌─────────────────────────────────────────────────────────────────────┐
│            STAGE 3: REPAIR STEPS PAGE 🔧 (Multiple Steps)           │
│                                                                       │
│  Step 1 of 6                                                         │
│  ████░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░                             │
│                                                                       │
│  ┌────────────────────────────────────────────────────────────┐    │
│  │ 1️⃣ Power Off Device Completely                             │    │
│  │    Est. time: 3 mins                                        │    │
│  │                                                              │    │
│  │ 📝 Instructions:                                            │    │
│  │ "Ensure the device is completely powered off. Remove        │    │
│  │  the battery if possible. Wait 30 seconds before..."       │    │
│  │                                                              │    │
│  │ 🔨 Tools Required:                                          │    │
│  │ ☑ Battery (if removable)                                    │    │
│  │ ☑ Good lighting                                             │    │
│  │                                                              │    │
│  │ ⚠️ Warning:                                                 │    │
│  │ "Do not attempt to work on a powered device. Ensure all    │    │
│  │  power is removed."                                         │    │
│  │                                                              │    │
│  │ ☐ I have completed this step and it was successful         │    │
│  │                                                              │    │
│  │ [Next Step] [Pause] [Stop]                                  │    │
│  └────────────────────────────────────────────────────────────┘    │
│                                                                       │
│  Key Rules:                                                          │
│  ✗ No bulk instructions (one instruction per step)                  │
│  ✓ User MUST confirm completion before advancing                    │
│  ✓ Can Pause (resume later) or Stop (abandon)                       │
│  ✓ Clear risk warnings displayed                                    │
└─────────────────────────────────────────────────────────────────────┘
           ↓                          ↓                      ↓
       [Next]                      [Pause]              [Stop]
         ↓                           ↓                    ↓
      Step 2                 Paused Status         Abandoned
         ↓                    (can resume)              ↓
      Step 3                                    Repair Index
         ↓
      Step 4
         ↓
      Step 5
         ↓
      Step 6 (Last)
         ↓
   [Finish Repair]
         ↓
┌─────────────────────────────────────────────────────────────────────┐
│              STAGE 4: REPAIR SUMMARY PAGE ✅                        │
│                                                                       │
│  ┌────────────────────────────────────────────────────────────┐    │
│  │  ✓ Repair Session Completed                                │    │
│  │                                                              │    │
│  │ Device & Issue Summary:                                     │    │
│  │ • Device: Laptop - Dell XPS                                │    │
│  │ • Duration: 45 minutes                                      │    │
│  │ • Problem: Battery not charging                             │    │
│  │                                                              │    │
│  │ Diagnosis Results:                                          │    │
│  │ • Issue: Battery connector loose                            │    │
│  │ • Confidence: 75%                                           │    │
│  │ • Risk: Medium                                              │    │
│  │                                                              │    │
│  │ Repair Outcome:                                             │    │
│  │ • Steps Completed: 6 of 6 ████████                          │    │
│  │ • Status: Successful ✓                                      │    │
│  │ • All steps: [✓][✓][✓][✓][✓][✓]                             │    │
│  │                                                              │    │
│  │ Final Recommendations:                                      │    │
│  │ ✓ Test Your Device                                          │    │
│  │ ✓ Monitor Performance (24-48 hours)                         │    │
│  │ ✓ Seek Help If Issues Persist                               │    │
│  │                                                              │    │
│  │ Feedback: [👍 Helpful] [👎 Not Helpful]                     │    │
│  │                                                              │    │
│  │ [Back to Repairs] [Start New Repair]                        │    │
│  └────────────────────────────────────────────────────────────┘    │
│                                                                       │
│  Stores: workflow_stage='summary', status='completed',              │
│          repair_outcome='successful', completed_at=now()            │
└─────────────────────────────────────────────────────────────────────┘
             ↙                                      ↘
      [Back to Repairs]                   [Start New Repair]
             ↓                                      ↓
       Repair Index              (Returns to Create Page)
```

## Decision Points

### After Diagnosis Result:
```
User Choice?
    ├─→ [Start DIY Repair] → Repair Steps Page (Step 1)
    └─→ [End Session] → Repair Index
```

### During Repair Steps:
```
User Choice?
    ├─→ [Next Step] → Next Step Page (if more steps exist)
    │                 → Summary Page (if last step)
    ├─→ [Pause] → Paused status (can resume later)
    └─→ [Stop] → Abandoned status (returns to index)
```

### After Repair Completion:
```
User Choice?
    ├─→ [Back to Repairs] → Repair History
    └─→ [Start New Repair] → Create Repair Page
```

## Data Flow

### What Gets Stored at Each Stage:

**After Create Repair:**
```
repair.status = 'active'
repair.workflow_stage = 'diagnosis'
repair.started_at = now()
```

**After Each Diagnosis Question:**
```
repair.diagnosis_results = [
    { question: "...", answer: "..." },
    { question: "...", answer: "..." }
]
```

**After Diagnosis Complete:**
```
repair.likely_issue = "..."
repair.confidence_percentage = 75
repair.risk_level = 'medium'
repair.recommended_path = 'diy'
repair.workflow_stage = 'diagnosis_result'
repair.repair_steps = [{ ... }, { ... }]  // AI-generated steps
```

**After Each Repair Step:**
```
repair.current_step = 1 (increments)
```

**After All Steps Complete:**
```
repair.workflow_stage = 'summary'
repair.status = 'completed'
repair.completed_at = now()
repair.repair_outcome = 'successful'  // or 'partial', 'unsuccessful'
```

## User Experience Timeline

```
Time    Action              Page                Database Change
────────────────────────────────────────────────────────────────
0:00    Create Repair       → Create Form       status='active'
0:30    Submit Problem      → Diagnosis Q1      workflow_stage='diagnosis'
1:00    Answer Questions    → Diagnosis Q2-5    diagnosis_results stored
2:00    Complete Diagnosis  → Diagnosis Result  likely_issue, etc. stored
3:00    [Choose DIY]        → Repair Step 1     repair_steps stored
3:10    Step 1 Complete     → Repair Step 2     current_step=1
3:20    Step 2 Complete     → Repair Step 3     current_step=2
...
5:00    Final Step Done     → Repair Summary    workflow_stage='summary'
5:30    [Back to Repairs]   → Repair Index      status='completed'
```

## Page Breakdown

| Page | Questions | Status | Tools | Risk Warnings | Buttons |
|------|-----------|--------|-------|---------------|---------|
| Diagnosis | 1 Q + 4 Options | Read | - | - | [Prev] [Next/Complete] |
| Diagnosis Result | - | Read | - | ⚠️ | [Start DIY] [End] |
| Repair Step 1 | - | Read | ✓ | ⚠️ | [✓] [Next] [Pause] [Stop] |
| Repair Step N | - | Read | ✓ | ⚠️ | [✓] [Next/Finish] [Pause] [Stop] |
| Repair Summary | - | Read | - | - | [Back] [New] |
