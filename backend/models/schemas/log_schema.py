from pydantic import BaseModel
from datetime import datetime
from typing import Optional

class LogBase(BaseModel):
    plate: str
    owner_name: str
    vehicle_type: str
    camera_name: str
    gate_name: str
    gate_action_result: str
    screenshot_url: Optional[str] = None
    ocr_confidence: Optional[float] = None

class LogCreate(LogBase):
    pass

class Log(LogBase):
    id: int
    timestamp: datetime

    class Config:
        from_attributes = True
