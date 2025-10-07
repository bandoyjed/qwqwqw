# Student Notification System

## Overview
The notification system provides real-time alerts to students when their queue ticket has been called by an administrator. The system includes multiple notification methods to ensure students don't miss their turn.

## Features

### 1. Visual Notifications
- **In-page Alert**: A prominent green notification appears on the student's page when called
- **Status Display**: Shows current ticket status (waiting, called, completed, skipped)
- **Animated Effects**: Pulsing animation and slide-in effects to grab attention

### 2. Audio Notifications
- **Web Audio API**: Plays a distinctive beep sound when called
- **Frequency Pattern**: Uses a specific tone pattern (800Hz → 1000Hz → 800Hz)
- **Volume Control**: Automatically adjusts volume to be noticeable but not jarring

### 3. Browser Notifications
- **Desktop Notifications**: Shows system-level notifications (with user permission)
- **Custom Icon**: Uses a green checkmark icon for visual recognition
- **Click to Focus**: Clicking the notification brings the browser window to focus

### 4. Auto-Refresh System
- **Real-time Updates**: Checks for status changes every 15 seconds
- **Position Tracking**: Continuously monitors queue position
- **Status Monitoring**: Automatically detects when ticket status changes

## How It Works

### For Students:
1. **Create Ticket**: Student creates a queue ticket as usual
2. **Auto-Monitoring**: System automatically checks status every 15 seconds
3. **Notification Trigger**: When admin clicks "Call" button, student receives:
   - Visual popup notification
   - Audio alert sound
   - Browser notification (if permitted)
   - Status display update

### For Administrators:
1. **Call Student**: Click the "Call" button next to a waiting ticket
2. **System Update**: Ticket status changes to "called" with timestamp
3. **Student Alert**: Student immediately receives all notification types

## Technical Implementation

### API Endpoints
- `POST /api/queue.php` with `action: 'check_status'` - Checks ticket status
- `POST /api/admin.php` with `action: 'call_next'` - Updates ticket to called status

### Frontend Components
- **Notification Container**: Fixed-position overlay for visual alerts
- **Audio Context**: Web Audio API for sound generation
- **Browser API**: Notification API for desktop alerts
- **Auto-refresh Timer**: 15-second interval for status checking

### Database Changes
- Uses existing `called_at` timestamp field
- No additional database modifications required

## Browser Compatibility
- **Visual Notifications**: All modern browsers
- **Audio Notifications**: Chrome, Firefox, Safari, Edge
- **Browser Notifications**: Chrome, Firefox, Safari, Edge (requires user permission)

## User Experience
- **Non-intrusive**: Only shows notifications when actually called
- **Dismissible**: Users can close notifications manually
- **Auto-dismiss**: Notifications fade out after 30 seconds
- **Permission-based**: Browser notifications only work with user consent

## Security Considerations
- **No Personal Data**: Notifications only show ticket number and service name
- **Client-side Only**: Audio and visual notifications run in browser
- **Permission Required**: Browser notifications require explicit user consent

## Testing the System
1. Create a student ticket
2. Open admin dashboard in another tab/window
3. Click "Call" button for the student's ticket
4. Observe all notification types trigger simultaneously
5. Test dismissal and auto-refresh functionality
