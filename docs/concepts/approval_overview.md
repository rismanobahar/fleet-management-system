# 🔄 Approval Workflow Logic

This chart describes how a request moves from a Driver to the final Fleet Admin.

```mermaid
flowchart TD
    Start([User Submits Request]) --> Check1{Manager Approval?}
    
    Check1 -- Rejected --> EndReject([Status: REJECTED])
    Check1 -- Approved --> Check2{Fleet Admin Approval?}
    
    Check2 -- Rejected --> EndReject
    Check2 -- Approved --> FinalAction[Status: APPROVED]
    
    FinalAction --> Notify[Notify User & Assign Car]
```