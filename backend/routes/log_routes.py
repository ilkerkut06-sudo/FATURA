from fastapi import APIRouter, Depends
from sqlalchemy.orm import Session
from typing import List
from backend.services import log_service
from backend.models.schemas import log_schema
from backend.config.database import get_db

router = APIRouter()

@router.post("/logs/", response_model=log_schema.Log)
async def create_log_entry(log: log_schema.LogCreate, db: Session = Depends(get_db)):
    # Note the 'await' keyword here because the service function is now async
    return await log_service.create_log_and_broadcast(db=db, log=log)

@router.get("/logs/", response_model=List[log_schema.Log])
def read_logs(skip: int = 0, limit: int = 100, db: Session = Depends(get_db)):
    logs = log_service.get_logs(db, skip=skip, limit=limit)
    return logs
