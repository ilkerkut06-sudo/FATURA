from sqlalchemy.orm import Session
from backend.models import log as log_model
from backend.models.schemas import log_schema
from backend.utils.websocket_manager import manager
import json
from datetime import datetime

# Custom JSON encoder to handle datetime objects
class DateTimeEncoder(json.JSONEncoder):
    def default(self, obj):
        if isinstance(obj, datetime):
            return obj.isoformat()
        return json.JSONEncoder.default(self, obj)

def get_logs(db: Session, skip: int = 0, limit: int = 100):
    return db.query(log_model.Log).order_by(log_model.Log.timestamp.desc()).offset(skip).limit(limit).all()

async def create_log_and_broadcast(db: Session, log: log_schema.LogCreate):
    # Create the log entry in the database
    db_log = log_model.Log(**log.model_dump())
    db.add(db_log)
    db.commit()
    db.refresh(db_log)

    # After saving, broadcast it to all connected WebSocket clients
    # We need to convert the SQLAlchemy object to a Pydantic model, then to a dict, and finally to JSON string
    log_schema_instance = log_schema.Log.model_validate(db_log)
    log_dict = log_schema_instance.model_dump()

    # Use the custom encoder for the datetime object
    log_json = json.dumps(log_dict, cls=DateTimeEncoder)

    await manager.broadcast(log_json)

    return db_log
