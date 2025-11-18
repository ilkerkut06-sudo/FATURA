from sqlalchemy import Column, Integer, String, DateTime, Float
from datetime import datetime
from backend.config.database import Base

class Log(Base):
    __tablename__ = "logs"

    id = Column(Integer, primary_key=True, index=True)
    plate = Column(String, index=True)
    owner_name = Column(String)
    vehicle_type = Column(String) # registered / guest / banned
    camera_name = Column(String)
    timestamp = Column(DateTime, default=datetime.utcnow)
    gate_name = Column(String)
    screenshot_url = Column(String, nullable=True)
    gate_action_result = Column(String) # success / failed
    ocr_confidence = Column(Float, nullable=True)
