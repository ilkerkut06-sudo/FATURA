from fastapi import APIRouter, WebSocket, WebSocketDisconnect
from backend.utils.websocket_manager import manager
import json

router = APIRouter()

@router.websocket("/ws/logs")
async def websocket_endpoint(websocket: WebSocket):
    await manager.connect(websocket)
    print("New WebSocket connection established.")
    try:
        while True:
            # We can listen for messages from the client if needed
            # For now, this is primarily a one-way broadcast from server to client
            data = await websocket.receive_text()
            # Example of echoing back or handling client messages
            # await manager.send_personal_message(f"You wrote: {data}", websocket)
    except WebSocketDisconnect:
        manager.disconnect(websocket)
        print("WebSocket connection closed.")
    except Exception as e:
        print(f"An error occurred in WebSocket: {e}")
        manager.disconnect(websocket)
