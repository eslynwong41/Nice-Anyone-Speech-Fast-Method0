here is the db structure for the project

Announcements
- id bigint
- Type archer (normal/special)
- Language
- description
- status
- admin_id
- Created
- updated

announcement_log
- id
- user_id
- announcement_id
- Status
- Created
- Updated



user_table
- Id
- Username
- Password
- Status
- Created
- Updated


mainly this announcement system can be create by admin but since i did not do the full system for admin so admin just able to add from db
when admin create announcements the announcement default will be status 1 which is active and the announcement will be auto generate for each users
since the requirement need me to generate 5 default announcement so you may see my default will auto generate 5 announcement for this system which mean users deault will have 5 announcements in their ui 

announcement log is the table store which log has been read or unread for each users 
so for the first announcement is mark for 1st user so in the announcement observer will auto update the status


for question 2 
Provide a way for the 1st customer to see all unread announcements

the query will be 

query select announcement.description from announcement_log left join with announcement ON announcement_log.announcement_id = announcement.id where announcement_log.user_id = user_id and announcement_log.status = 0

announcement_log.status = 0 is unread
announcement_log.status = 1 is read


for qustion 3
Provide a mechanism to mark an announcement as "read" for a specific customer.
the admin able to select which user and which announcement and mark as read in system








CONCLUSION
total time spent = 1hour or less not hard for the quiz just maybe need time to enhance it to be a prefer system
mainly is using in set up db in my local
AI (claude) is use to check my code izit got bugs or error and (Chatgpt for the announcementobserver part cause long time no use it so not sure the correct way to use)

Thank you for your time and hopefully will get a good news from your end
