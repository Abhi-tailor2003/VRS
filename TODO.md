# TODO for Modifying Birthday/Anniversary SMS and Notification APIs

## Tasks
- [x] Modify API/send-birthday-anniversary-sms.php to include store_id in queries
- [x] Update logic in send-birthday-anniversary-sms.php to group customers by store_id and build messages (single customer name or count)
- [x] Replace SMS sending with curl calls to send-notification.php for each store
- [x] Modify API/send-notification.php to accept user_id parameter and filter tokens by user_id
- [ ] Test the modified APIs to ensure notifications are sent to store owners correctly
