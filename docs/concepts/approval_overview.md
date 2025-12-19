# 🔄 Approval Workflow Logic

This chart describes how a request moves from a Driver to the final Fleet Admin.

```mermaid
flowchart TD
    %% Actors
    User([👤 Employee])
    Manager([👔 Manager])
    Admin([🔧 Fleet Admin])
    System([🖥️ System/DB])
    
    %% Steps
    Start((Start)) --> User
    User -->|1. Log In & Check Availability| Dashboard[View Dashboard]
    Dashboard -->|2. Submit Request| Form[/Fill Request Form/]
    
    Form -->|Save to DB| System
    System -->|Set Status: Pending Manager| NotifyMgr{Notify Manager}
    
    NotifyMgr --> Manager
    Manager -->|3. Review Request| Decision1{Approve?}
    
    Decision1 -- NO --> Reject1[Set Status: REJECTED]
    Reject1 --> NotifyUserEnd([Notify Employee: REJECTED])
    
    Decision1 -- YES --> Step2[Set Status: PENDING ADMIN]
    Step2 --> NotifyAdmin{Notify Admin}
    
    NotifyAdmin --> Admin
    Admin -->|4. Check Inventory| CheckCar{Car Available?}
    
    CheckCar -- NO --> Reject2[Set Status: REJECTED / WAITLIST]
    Reject2 --> NotifyUserEnd
    
    CheckCar -- YES --> Assign[Assign Vehicle ID]
    Assign --> FinalApprove[Set Status: APPROVED]
    
    FinalApprove --> UpdateCar[Update Vehicle Status: IN USE]
    UpdateCar --> NotifyUserSuccess([Notify Employee: APPROVED])
    
    NotifyUserSuccess --> Output[/Generates Gate Pass PDF/]
    Output --> End((Trip Starts))
```

