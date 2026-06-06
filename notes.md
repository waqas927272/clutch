# Models

# User
- firstname
- lastname
- email
- password

- last_online
- role 		(admin|driver|owner)

# UserMeta
- user_id
- type 		(null=>text|file) (file => use morphMany relationship)
- key
- value 	(text)

# Attachment
- user_id
- attachment_type
- attachment_id
- key 			(unique key to identify a particular attachment, like profile_pic, driver_liscence)
- file
- thumb 	(only in type=>image)
- type 		(file|image)
- text

# Vehicle ==========> NO LONGER UNDER USE
- user_id
- brand
- model
- mileage 		(integer => miles/litre)
- allowed_mileage 		(integer => miles/day)
<!-- still needs more details -->
# VehicleMeta ???

# Listing
- user_id
- address
- car_brand
- car_model
- car_year
- car_color
- car_description
- features 				(json array in DB)
- daily_price
- weekly_discount
- monthly_discount
- fuel 				
- mileage 		(integer => miles/litre)
- allowed_mileage 		(integer => miles/day)
- _registration_file_ => Attachment
- registration_expiry
- _owner_id_file_ => Attachment
- owner_id_expiry
- _owner_address_file_ => Attachment
- tracker
- status 				(draft|complete)



# Order   ======> NO LONGER USED IN PLACE OF **LISTING**
- user_id
- listing_id
- type
<!-- - price -->
- timeframe 		(fixed|indefinite)
- start_date
- end_date
<!-- - days_of_driving 		??? -->
- status			(pending|approved|completed)

# Chat
- sender_id 		(User)
- receiver_id		(User)
- text
- status 			(send|delivered|seen)

# Notification
- user_id 			(User => the user who will SEE the notification)
- type 				(chat|orders|approvals|rejections|TBA)
- seen 				(0|1)

- parent_object_type 	(The model class of whatever triggered this notification, like Chat, Order etc)
- parent_object_id		(ID of the object that triggered it)
- trigger_user_id		(The user that triggered it)
- body
- link


<!-- ................................. -->
# Common Meta
- language
- home_address
- home_address_verification 		(file)
- driver liscence					(file)
- liscence number
- front_photo						(file => image)
- side_photo						(file => image)
- nin
- bvc

<!-- ................................. -->
# Important Notes
Owner has many Listings and it has all details in it (as opposed to a separate Vehicle class before). Driver can Order a Listing


<!-- ................................. -->
# Junk

