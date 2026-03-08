# CREATING TABLES

create table users(
	id bigint auto_increment primary key,
	email varchar(255) unique,
	password varchar(255),
	created_at timestamp,
	updated_at timestamp,
	deleted_at timestamp
);
create table parent_relationship(
	id bigint auto_increment primary key,
	relation varchar(255),
	created_at timestamp,
	updated_at timestamp,
	deleted_at timestamp
);

create table parent_info(
	id bigint auto_increment primary key,
	user_id bigint,
	name varchar(255),
	contact_number varchar(255),
	relation_id bigint,
	created_at timestamp,
	updated_at timestamp,
	deleted_at timestamp,
	FOREIGN KEY (user_id) REFERENCES users(id),
	FOREIGN KEY (relation_id) REFERENCES parent_relationship(id)
);

create table roles(
	id bigint auto_increment primary key,
	role varchar(255) unique,
	created_at timestamp,
	updated_at timestamp,
	deleted_at timestamp
);

create table user_with_roles(
	id bigint auto_increment primary key,
	user_id bigint,
	role_id bigint,
	 created_at timestamp,
	updated_at timestamp,
	deleted_at timestamp,

	FOREIGN KEY (user_id) REFERENCES users(id),
	FOREIGN KEY (role_id) REFERENCES roles(id)
);

create table statuses (
	id bigint auto_increment primary key,
	status varchar(255),
	created_at timestamp,
	updated_at timestamp,
	deleted_at timestamp
);

create table students(
	id bigint auto_increment primary key,
    parent_id bigint,
	student_id varchar(255),
    name varchar(255),
    birthdate DATE,
    status_id bigint,
    created_at timestamp,
	updated_at timestamp,
	deleted_at timestamp,
    
    FOREIGN KEY (parent_id) REFERENCES parent_info(id),
	FOREIGN KEY (status_id) REFERENCES statuses(id)
);

-- CREATE VIEW StudentView
create view studentView as (
	SELECT 
		std.id,
        std.student_id,
        std.parent_id,
        std.name,
        std.birthdate,
        std.status_id,
        stat.status,
        pi.name as parent_name,
        u.email,
        pi.contact_number,
        pr.relation
    FROM students as std
    LEFT JOIN statuses as stat
		ON stat.id = std.status_id
	LEFT JOIN parent_info as pi
		on pi.id = std.parent_id
	LEFT JOIN users AS u
		on u.id = pi.user_id
	LEFT JOIN parent_relationship AS pr
		on pr.id = pi.relation_id
);

-- ====================== create roles ====================
-- insert into roles (role, created_at, updated_at) values ("admin", NOW(), NOW());
-- insert into roles (role, created_at, updated_at) values ("user", NOW(), NOW());
-- insert into roles (role, created_at, updated_at) values ("staff", NOW(), NOW());

-- ====================== create relation ====================
-- insert into parent_relationship (relation, created_at, updated_at) values ("Mother", NOW(), NOW());
-- insert into parent_relationship (relation, created_at, updated_at) values ("Father", NOW(), NOW());

-- ====================== create Statuses ====================
-- insert into statuses (status, created_at, updated_at) values ("PENDING", NOW(), NOW());
-- insert into statuses (status, created_at, updated_at) values ("APPROVED", NOW(), NOW());
-- insert into statuses (status, created_at, updated_at) values ("REJECTED", NOW(), NOW());

-- ====================== create admin/staff user ====================
INSERT INTO users(id, email, password) values (1, 'admin@gmail.com', '$2y$10$4kboybsLFjLba9.rXZT8yuW6kDyL4gBNnmNGB20UNcPmYcBaabe1O');
INSERT INTO users(id, email, password) values (2, 'staff@gmail.com', '$2y$10$4kboybsLFjLba9.rXZT8yuW6kDyL4gBNnmNGB20UNcPmYcBaabe1O');

-- ====================== set admin/staff user ====================
INSERT INTO user_with_roles(user_id, role_id) values (1,1);
INSERT INTO user_with_roles(user_id, role_id) values (2,3);