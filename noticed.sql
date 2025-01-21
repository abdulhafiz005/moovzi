--
-- PostgreSQL database dump
--

-- Dumped from database version 9.6.19
-- Dumped by pg_dump version 9.6.19

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- Name: plpgsql; Type: EXTENSION; Schema: -; Owner: 
--

CREATE EXTENSION IF NOT EXISTS plpgsql WITH SCHEMA pg_catalog;


--
-- Name: EXTENSION plpgsql; Type: COMMENT; Schema: -; Owner: 
--

COMMENT ON EXTENSION plpgsql IS 'PL/pgSQL procedural language';


SET default_tablespace = '';

SET default_with_oids = false;

--
-- Name: categories; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.categories (
    category_id integer NOT NULL,
    lang_code character varying(5) DEFAULT 'en'::character varying NOT NULL,
    category_name character varying(256) NOT NULL,
    unique_category_code character varying(128) NOT NULL,
    unique_category_text character varying(128) NOT NULL,
    category_image character varying(512),
    category_icon character varying(512),
    created_by integer NOT NULL,
    parent_category_id integer DEFAULT 0 NOT NULL,
    category_status smallint DEFAULT '1'::smallint NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.categories OWNER TO postgres;

--
-- Name: COLUMN categories.category_name; Type: COMMENT; Schema: public; Owner: postgres
--

COMMENT ON COLUMN public.categories.category_name IS 'should be in lowercase';


--
-- Name: COLUMN categories.unique_category_code; Type: COMMENT; Schema: public; Owner: postgres
--

COMMENT ON COLUMN public.categories.unique_category_code IS 'a unique code created during the category creation';


--
-- Name: COLUMN categories.unique_category_text; Type: COMMENT; Schema: public; Owner: postgres
--

COMMENT ON COLUMN public.categories.unique_category_text IS 'a unique code category text using category name field, usally used in website for better seo';


--
-- Name: COLUMN categories.category_image; Type: COMMENT; Schema: public; Owner: postgres
--

COMMENT ON COLUMN public.categories.category_image IS 'category image/logo file';


--
-- Name: COLUMN categories.category_icon; Type: COMMENT; Schema: public; Owner: postgres
--

COMMENT ON COLUMN public.categories.category_icon IS 'category image/logo file';


--
-- Name: COLUMN categories.category_status; Type: COMMENT; Schema: public; Owner: postgres
--

COMMENT ON COLUMN public.categories.category_status IS '0-inactive,1-active';


--
-- Name: categories_category_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.categories_category_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.categories_category_id_seq OWNER TO postgres;

--
-- Name: categories_category_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.categories_category_id_seq OWNED BY public.categories.category_id;


--
-- Name: category_languages; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.category_languages (
    category_lang_id integer NOT NULL,
    category_id_fk integer NOT NULL,
    lang_code character varying(5) NOT NULL,
    category_localized_name character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.category_languages OWNER TO postgres;

--
-- Name: category_languages_category_lang_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.category_languages_category_lang_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.category_languages_category_lang_id_seq OWNER TO postgres;

--
-- Name: category_languages_category_lang_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.category_languages_category_lang_id_seq OWNED BY public.category_languages.category_lang_id;


--
-- Name: countries; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.countries (
    country_id integer NOT NULL,
    country_name character varying(128) NOT NULL,
    dial_code character varying(16) NOT NULL,
    iso_code character varying(16) NOT NULL,
    lang_code character varying(4) NOT NULL,
    country_status integer DEFAULT 1 NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.countries OWNER TO postgres;

--
-- Name: countries_country_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.countries_country_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.countries_country_id_seq OWNER TO postgres;

--
-- Name: countries_country_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.countries_country_id_seq OWNED BY public.countries.country_id;


--
-- Name: country_languages; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.country_languages (
    country_lang_id integer NOT NULL,
    lang_code character varying(4) NOT NULL,
    country_id_fk integer NOT NULL,
    country_localized_name character varying(128) NOT NULL
);


ALTER TABLE public.country_languages OWNER TO postgres;

--
-- Name: country_languages_country_lang_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.country_languages_country_lang_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.country_languages_country_lang_id_seq OWNER TO postgres;

--
-- Name: country_languages_country_lang_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.country_languages_country_lang_id_seq OWNED BY public.country_languages.country_lang_id;


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection text NOT NULL,
    queue text NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT now() NOT NULL
);


ALTER TABLE public.failed_jobs OWNER TO postgres;

--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.failed_jobs_id_seq OWNER TO postgres;

--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: languages; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.languages (
    language_id integer NOT NULL,
    language_name character varying(255) NOT NULL,
    lang_code character varying(4) DEFAULT 'en'::character varying NOT NULL,
    language_status integer DEFAULT 1 NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.languages OWNER TO postgres;

--
-- Name: languages_language_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.languages_language_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.languages_language_id_seq OWNER TO postgres;

--
-- Name: languages_language_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.languages_language_id_seq OWNED BY public.languages.language_id;


--
-- Name: malls; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.malls (
    mall_id integer NOT NULL,
    mall_name character varying(255) NOT NULL,
    lang_code character varying(4) DEFAULT 'en'::character varying NOT NULL,
    mall_status integer DEFAULT 1 NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.malls OWNER TO postgres;

--
-- Name: malls_mall_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.malls_mall_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.malls_mall_id_seq OWNER TO postgres;

--
-- Name: malls_mall_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.malls_mall_id_seq OWNED BY public.malls.mall_id;


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


ALTER TABLE public.migrations OWNER TO postgres;

--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.migrations_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.migrations_id_seq OWNER TO postgres;

--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: password_resets; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.password_resets (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp(0) without time zone
);


ALTER TABLE public.password_resets OWNER TO postgres;

--
-- Name: personal_access_tokens; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.personal_access_tokens (
    id bigint NOT NULL,
    tokenable_type character varying(255) NOT NULL,
    tokenable_id bigint NOT NULL,
    name character varying(255) NOT NULL,
    token character varying(64) NOT NULL,
    abilities text,
    last_used_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.personal_access_tokens OWNER TO postgres;

--
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.personal_access_tokens_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.personal_access_tokens_id_seq OWNER TO postgres;

--
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.personal_access_tokens_id_seq OWNED BY public.personal_access_tokens.id;


--
-- Name: role_permissions; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.role_permissions (
    permission_id integer NOT NULL,
    user_role_id_fk integer NOT NULL,
    module_key character varying(255) NOT NULL,
    permissions text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.role_permissions OWNER TO postgres;

--
-- Name: role_permissions_permission_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.role_permissions_permission_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.role_permissions_permission_id_seq OWNER TO postgres;

--
-- Name: role_permissions_permission_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.role_permissions_permission_id_seq OWNED BY public.role_permissions.permission_id;


--
-- Name: type_of_stores; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.type_of_stores (
    type_of_store_id integer NOT NULL,
    store_name character varying(255) NOT NULL,
    lang_code character varying(4) DEFAULT 'en'::character varying NOT NULL,
    store_status integer DEFAULT 1 NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.type_of_stores OWNER TO postgres;

--
-- Name: type_of_stores_type_of_store_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.type_of_stores_type_of_store_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.type_of_stores_type_of_store_id_seq OWNER TO postgres;

--
-- Name: type_of_stores_type_of_store_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.type_of_stores_type_of_store_id_seq OWNED BY public.type_of_stores.type_of_store_id;


--
-- Name: user_roles; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.user_roles (
    role_id integer NOT NULL,
    role_name character varying(255) NOT NULL,
    role_status integer DEFAULT 1 NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.user_roles OWNER TO postgres;

--
-- Name: user_roles_role_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.user_roles_role_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.user_roles_role_id_seq OWNER TO postgres;

--
-- Name: user_roles_role_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.user_roles_role_id_seq OWNED BY public.user_roles.role_id;


--
-- Name: users; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    name character varying(255),
    email character varying(255),
    dial_code character varying(255),
    phone character varying(255) NOT NULL,
    phone_verified integer DEFAULT 0 NOT NULL,
    password character varying(255) NOT NULL,
    email_verified_at timestamp(0) without time zone,
    role_id integer DEFAULT 0 NOT NULL,
    user_type integer DEFAULT 3 NOT NULL,
    first_name character varying(255),
    last_name character varying(255),
    user_image character varying(255),
    user_phone_otp character varying(255),
    user_device_token character varying(255),
    user_device_type character varying(255),
    user_access_token character varying(255),
    firebase_user_key character varying(255),
    dob date,
    gender integer DEFAULT 1 NOT NULL,
    intrest_gender integer DEFAULT 13 NOT NULL,
    nationality integer DEFAULT 0 NOT NULL,
    current_status integer DEFAULT 0 NOT NULL,
    about_me text,
    remember_token character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    user_status integer DEFAULT 1 NOT NULL,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.users OWNER TO postgres;

--
-- Name: COLUMN users.user_type; Type: COMMENT; Schema: public; Owner: postgres
--

COMMENT ON COLUMN public.users.user_type IS '1-super admin,2-admin users,3-customer ,4 seller';


--
-- Name: COLUMN users.gender; Type: COMMENT; Schema: public; Owner: postgres
--

COMMENT ON COLUMN public.users.gender IS '1-male,2-female,3 others';


--
-- Name: COLUMN users.intrest_gender; Type: COMMENT; Schema: public; Owner: postgres
--

COMMENT ON COLUMN public.users.intrest_gender IS '1-male,2-female,3 both';


--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.users_id_seq OWNER TO postgres;

--
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- Name: categories category_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.categories ALTER COLUMN category_id SET DEFAULT nextval('public.categories_category_id_seq'::regclass);


--
-- Name: category_languages category_lang_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.category_languages ALTER COLUMN category_lang_id SET DEFAULT nextval('public.category_languages_category_lang_id_seq'::regclass);


--
-- Name: countries country_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.countries ALTER COLUMN country_id SET DEFAULT nextval('public.countries_country_id_seq'::regclass);


--
-- Name: country_languages country_lang_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.country_languages ALTER COLUMN country_lang_id SET DEFAULT nextval('public.country_languages_country_lang_id_seq'::regclass);


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: languages language_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.languages ALTER COLUMN language_id SET DEFAULT nextval('public.languages_language_id_seq'::regclass);


--
-- Name: malls mall_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.malls ALTER COLUMN mall_id SET DEFAULT nextval('public.malls_mall_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: personal_access_tokens id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.personal_access_tokens ALTER COLUMN id SET DEFAULT nextval('public.personal_access_tokens_id_seq'::regclass);


--
-- Name: role_permissions permission_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.role_permissions ALTER COLUMN permission_id SET DEFAULT nextval('public.role_permissions_permission_id_seq'::regclass);


--
-- Name: type_of_stores type_of_store_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.type_of_stores ALTER COLUMN type_of_store_id SET DEFAULT nextval('public.type_of_stores_type_of_store_id_seq'::regclass);


--
-- Name: user_roles role_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.user_roles ALTER COLUMN role_id SET DEFAULT nextval('public.user_roles_role_id_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Data for Name: categories; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.categories (category_id, lang_code, category_name, unique_category_code, unique_category_text, category_image, category_icon, created_by, parent_category_id, category_status, created_at, updated_at, deleted_at) FROM stdin;
3	en	Actvitieis	ACTVITIEIS640EDC834815A	actvitieis	1678695555640edc8332d2e.jpg	1678695555640edc833598b.jpg	1	0	1	2023-03-13 08:19:15	2023-03-13 08:19:15	\N
4	en	Beach Days	BEACHDAYS640EDCC2697F5	beach-days	1678695618640edcc24c26e.jpg	1678695618640edcc250372.jpg	1	3	1	2023-03-13 08:20:18	2023-03-13 08:28:11	\N
5	en	testjhjj	TEST640EDF0CB5CB2	testjhjj	1678696307640edf737ec6a.jpg		1	0	1	2023-03-13 08:30:04	2023-03-13 08:32:02	2023-03-13 08:32:02
\.


--
-- Name: categories_category_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.categories_category_id_seq', 5, true);


--
-- Data for Name: category_languages; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.category_languages (category_lang_id, category_id_fk, lang_code, category_localized_name, created_at, updated_at) FROM stdin;
\.


--
-- Name: category_languages_category_lang_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.category_languages_category_lang_id_seq', 1, false);


--
-- Data for Name: countries; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.countries (country_id, country_name, dial_code, iso_code, lang_code, country_status, created_at, updated_at, deleted_at) FROM stdin;
1	Afghanistan	93	AF	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
2	Aland Islands	358	AX	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
3	Albania	355	AL	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
4	Algeria	213	DZ	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
5	AmericanSamoa	1684	AS	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
6	Andorra	376	AD	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
7	Angola	244	AO	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
8	Anguilla	1264	AI	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
9	Antarctica	672	AQ	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
10	Antigua and Barbuda	1268	AG	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
11	Argentina	54	AR	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
12	Armenia	374	AM	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
13	Aruba	297	AW	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
14	Australia	61	AU	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
15	Austria	43	AT	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
16	Azerbaijan	994	AZ	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
17	Bahamas	1242	BS	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
18	Bahrain	973	BH	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
19	Bangladesh	880	BD	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
20	Barbados	1246	BB	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
21	Belarus	375	BY	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
22	Belgium	32	BE	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
23	Belize	501	BZ	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
24	Benin	229	BJ	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
25	Bermuda	1441	BM	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
26	Bhutan	975	BT	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
27	Bolivia, Plurinational State of	591	BO	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
28	Bosnia and Herzegovina	387	BA	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
29	Botswana	267	BW	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
30	Brazil	55	BR	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
31	British Indian Ocean Territory	246	IO	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
32	Brunei Darussalam	673	BN	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
33	Bulgaria	359	BG	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
34	Burkina Faso	226	BF	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
35	Burundi	257	BI	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
36	Cambodia	855	KH	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
37	Cameroon	237	CM	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
38	Canada	1	CA	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
39	Cape Verde	238	CV	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
40	Cayman Islands	 345	KY	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
41	Central African Republic	236	CF	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
42	Chad	235	TD	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
43	Chile	56	CL	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
44	China	86	CN	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
45	Christmas Island	61	CX	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
46	Cocos (Keeling) Islands	61	CC	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
47	Colombia	57	CO	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
48	Comoros	269	KM	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
49	Congo	242	CG	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
50	Congo, The Democratic Republic of the Congo	243	CD	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
51	Cook Islands	682	CK	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
52	Costa Rica	506	CR	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
53	Cote d'Ivoire	225	CI	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
54	Croatia	385	HR	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
55	Cuba	53	CU	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
56	Cyprus	357	CY	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
57	Czech Republic	420	CZ	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
58	Denmark	45	DK	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
59	Djibouti	253	DJ	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
60	Dominica	1767	DM	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
61	Dominican Republic	1849	DO	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
62	Ecuador	593	EC	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
63	Egypt	20	EG	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
64	El Salvador	503	SV	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
65	Equatorial Guinea	240	GQ	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
66	Eritrea	291	ER	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
67	Estonia	372	EE	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
68	Ethiopia	251	ET	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
69	Falkland Islands (Malvinas)	500	FK	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
70	Faroe Islands	298	FO	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
71	Fiji	679	FJ	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
72	Finland	358	FI	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
73	France	33	FR	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
74	French Guiana	594	GF	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
75	French Polynesia	689	PF	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
76	Gabon	241	GA	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
77	Gambia	220	GM	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
78	Georgia	995	GE	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
79	Germany	49	DE	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
80	Ghana	233	GH	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
81	Gibraltar	350	GI	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
82	Greece	30	GR	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
83	Greenland	299	GL	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
84	Grenada	1473	GD	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
85	Guadeloupe	590	GP	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
86	Guam	1671	GU	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
87	Guatemala	502	GT	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
88	Guernsey	44	GG	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
89	Guinea	224	GN	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
90	Guinea-Bissau	245	GW	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
91	Guyana	595	GY	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
92	Haiti	509	HT	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
93	Holy See (Vatican City State)	379	VA	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
94	Honduras	504	HN	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
95	Hong Kong	852	HK	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
96	Hungary	36	HU	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
100	Iran, Islamic Republic of Persian Gulf	98	IR	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
101	Iraq	964	IQ	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
102	Ireland	353	IE	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
103	Isle of Man	44	IM	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
104	Israel	972	IL	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
105	Italy	39	IT	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
106	Jamaica	1876	JM	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
107	Japan	81	JP	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
108	Jersey	44	JE	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
109	Jordan	962	JO	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
110	Kazakhstan	77	KZ	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
111	Kenya	254	KE	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
112	Kiribati	686	KI	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
113	Korea, Democratic People's Republic of Korea	850	KP	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
114	Korea, Republic of South Korea	82	KR	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
115	Kuwait	965	KW	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
116	Kyrgyzstan	996	KG	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
117	Laos	856	LA	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
118	Latvia	371	LV	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
119	Lebanon	961	LB	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
120	Lesotho	266	LS	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
121	Liberia	231	LR	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
122	Libyan Arab Jamahiriya	218	LY	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
123	Liechtenstein	423	LI	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
124	Lithuania	370	LT	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
125	Luxembourg	352	LU	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
126	Macao	853	MO	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
127	Macedonia	389	MK	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
128	Madagascar	261	MG	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
129	Malawi	265	MW	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
130	Malaysia	60	MY	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
131	Maldives	960	MV	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
132	Mali	223	ML	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
133	Malta	356	MT	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
134	Marshall Islands	692	MH	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
135	Martinique	596	MQ	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
136	Mauritania	222	MR	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
137	Mauritius	230	MU	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
138	Mayotte	262	YT	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
139	Mexico	52	MX	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
140	Micronesia, Federated States of Micronesia	691	FM	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
141	Moldova	373	MD	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
142	Monaco	377	MC	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
143	Mongolia	976	MN	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
144	Montenegro	382	ME	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
145	Montserrat	1664	MS	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
146	Morocco	212	MA	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
147	Mozambique	258	MZ	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
148	Myanmar	95	MM	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
149	Namibia	264	NA	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
150	Nauru	674	NR	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
151	Nepal	977	NP	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
152	Netherlands	31	NL	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
153	Netherlands Antilles	599	AN	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
154	New Caledonia	687	NC	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
155	New Zealand	64	NZ	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
156	Nicaragua	505	NI	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
157	Niger	227	NE	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
158	Nigeria	234	NG	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
159	Niue	683	NU	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
160	Norfolk Island	672	NF	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
161	Northern Mariana Islands	1670	MP	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
162	Norway	47	NO	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
163	Oman	968	OM	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
164	Pakistan	92	PK	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
165	Palau	680	PW	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
166	Palestinian Territory, Occupied	970	PS	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
167	Panama	507	PA	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
168	Papua New Guinea	675	PG	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
169	Paraguay	595	PY	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
170	Peru	51	PE	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
171	Philippines	63	PH	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
172	Pitcairn	872	PN	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
173	Poland	48	PL	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
174	Portugal	351	PT	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
175	Puerto Rico	1939	PR	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
176	Qatar	974	QA	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
177	Romania	40	RO	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
178	Russia	7	RU	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
179	Rwanda	250	RW	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
180	Reunion	262	RE	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
181	Saint Barthelemy	590	BL	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
182	Saint Helena, Ascension and Tristan Da Cunha	290	SH	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
183	Saint Kitts and Nevis	1869	KN	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
184	Saint Lucia	1758	LC	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
185	Saint Martin	590	MF	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
186	Saint Pierre and Miquelon	508	PM	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
187	Saint Vincent and the Grenadines	1784	VC	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
188	Samoa	685	WS	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
189	San Marino	378	SM	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
190	Sao Tome and Principe	239	ST	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
191	Saudi Arabia	966	SA	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
192	Senegal	221	SN	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
193	Serbia	381	RS	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
194	Seychelles	248	SC	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
195	Sierra Leone	232	SL	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
196	Singapore	65	SG	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
197	Slovakia	421	SK	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
198	Slovenia	386	SI	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
199	Solomon Islands	677	SB	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
200	Somalia	252	SO	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
201	South Africa	27	ZA	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
202	South Sudan	211	SS	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
203	South Georgia and the South Sandwich Islands	500	GS	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
204	Spain	34	ES	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
205	Sri Lanka	94	LK	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
206	Sudan	249	SD	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
207	Suriname	597	SR	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
208	Svalbard and Jan Mayen	47	SJ	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
209	Swaziland	268	SZ	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
210	Sweden	46	SE	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
211	Switzerland	41	CH	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
212	Syrian Arab Republic	963	SY	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
213	Taiwan	886	TW	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
214	Tajikistan	992	TJ	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
215	Tanzania, United Republic of Tanzania	255	TZ	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
216	Thailand	66	TH	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
217	Timor-Leste	670	TL	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
218	Togo	228	TG	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
219	Tokelau	690	TK	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
220	Tonga	676	TO	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
221	Trinidad and Tobago	1868	TT	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
222	Tunisia	216	TN	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
223	Turkey	90	TR	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
224	Turkmenistan	993	TM	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
225	Turks and Caicos Islands	1649	TC	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
226	Tuvalu	688	TV	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
227	Uganda	256	UG	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
228	Ukraine	380	UA	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
229	United Arab Emirates	971	AE	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
230	United Kingdom	44	GB	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
231	United States	1	US	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
232	Uruguay	598	UY	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
233	Uzbekistan	998	UZ	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
234	Vanuatu	678	VU	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
235	Venezuela, Bolivarian Republic of Venezuela	58	VE	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
236	Vietnam	84	VN	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
237	Virgin Islands, British	1284	VG	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
238	Virgin Islands, U.S.	1340	VI	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
239	Wallis and Futuna	681	WF	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
240	Yemen	967	YE	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
241	Zambia	260	ZM	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
242	Zimbabwe	263	ZW	en	1	2023-03-13 06:00:56	2023-03-13 06:00:56	\N
244	india	91	in	en	1	2023-03-13 06:35:08	2023-03-13 06:35:08	\N
245	india2	91	in	en	1	2023-03-13 06:35:28	2023-03-13 06:35:28	\N
\.


--
-- Name: countries_country_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.countries_country_id_seq', 245, true);


--
-- Data for Name: country_languages; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.country_languages (country_lang_id, lang_code, country_id_fk, country_localized_name) FROM stdin;
\.


--
-- Name: country_languages_country_lang_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.country_languages_country_lang_id_seq', 1, false);


--
-- Data for Name: failed_jobs; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.failed_jobs (id, uuid, connection, queue, payload, exception, failed_at) FROM stdin;
\.


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- Data for Name: languages; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.languages (language_id, language_name, lang_code, language_status, created_at, updated_at, deleted_at) FROM stdin;
1	English	en	1	2023-03-13 07:56:18	2023-03-13 07:56:37	\N
2	englishasda	en	0	2023-03-13 07:56:47	2023-03-13 07:57:21	2023-03-13 07:57:21
\.


--
-- Name: languages_language_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.languages_language_id_seq', 2, true);


--
-- Data for Name: malls; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.malls (mall_id, mall_name, lang_code, mall_status, created_at, updated_at, deleted_at) FROM stdin;
1	lulu	en	1	2023-03-13 09:19:37	2023-03-13 09:19:55	2023-03-13 09:19:55
2	lulu	en	1	2023-03-13 09:20:05	2023-03-13 09:20:05	\N
3	lulu2	en	1	2023-03-13 09:20:20	2023-03-13 09:20:29	2023-03-13 09:20:29
\.


--
-- Name: malls_mall_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.malls_mall_id_seq', 3, true);


--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.migrations (id, migration, batch) FROM stdin;
5	2014_10_12_000000_create_users_table	1
6	2014_10_12_100000_create_password_resets_table	1
7	2019_08_19_000000_create_failed_jobs_table	1
8	2019_12_14_000001_create_personal_access_tokens_table	1
9	2023_03_02_092318_create_user_roles_table	2
10	2023_03_02_093403_create_role_permissions_table	2
13	2023_03_05_171740_create_table_countries	3
14	2023_03_05_172109_create_table_country_languages	3
15	2023_03_13_065242_create_languages_table	4
16	2023_02_19_174049_create_categories_table	5
17	2023_02_23_161940_create_category_languages_table	5
18	2023_03_13_090440_create_malls_table	6
19	2023_03_13_092507_create_type_of_stores_table	7
20	2023_03_13_101900_alter_users_add_extra_fields	8
\.


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.migrations_id_seq', 20, true);


--
-- Data for Name: password_resets; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.password_resets (email, token, created_at) FROM stdin;
\.


--
-- Data for Name: personal_access_tokens; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.personal_access_tokens (id, tokenable_type, tokenable_id, name, token, abilities, last_used_at, created_at, updated_at) FROM stdin;
\.


--
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.personal_access_tokens_id_seq', 1, false);


--
-- Data for Name: role_permissions; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.role_permissions (permission_id, user_role_id_fk, module_key, permissions, created_at, updated_at) FROM stdin;
1	2	dashboard	["r"]	2023-03-02 10:16:28	2023-03-02 10:16:28
2	2	category	["c","r","u","d"]	2023-03-02 10:16:28	2023-03-02 10:16:28
3	3	dashboard	["r"]	2023-03-02 10:23:16	2023-03-02 10:23:16
4	3	user_roles	["c","r","u","d"]	2023-03-02 10:23:16	2023-03-02 10:23:16
5	4	dashboard	["r"]	2023-03-13 03:28:36	2023-03-13 03:28:36
6	4	category	["c","r","u","d"]	2023-03-13 03:28:36	2023-03-13 03:28:36
7	4	user_roles	["c","r","u","d"]	2023-03-13 03:28:36	2023-03-13 03:28:36
\.


--
-- Name: role_permissions_permission_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.role_permissions_permission_id_seq', 7, true);


--
-- Data for Name: type_of_stores; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.type_of_stores (type_of_store_id, store_name, lang_code, store_status, created_at, updated_at, deleted_at) FROM stdin;
2	Cafe	en	1	2023-03-13 09:54:59	2023-03-13 09:54:59	\N
1	Cafe2	en	1	2023-03-13 09:54:09	2023-03-13 09:55:40	2023-03-13 09:55:40
\.


--
-- Name: type_of_stores_type_of_store_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.type_of_stores_type_of_store_id_seq', 2, true);


--
-- Data for Name: user_roles; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.user_roles (role_id, role_name, role_status, created_at, updated_at, deleted_at) FROM stdin;
4	Accountant	1	2023-03-13 03:28:36	2023-03-13 05:16:09	\N
3	testsoroaj	1	2023-03-02 10:23:16	2023-03-13 05:24:56	2023-03-13 05:24:56
1	test	1	2023-03-02 10:15:21	2023-03-13 05:25:10	2023-03-13 05:25:10
2	test2	1	2023-03-02 10:16:28	2023-03-13 05:27:50	2023-03-13 05:27:50
\.


--
-- Name: user_roles_role_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.user_roles_role_id_seq', 4, true);


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.users (id, name, email, dial_code, phone, phone_verified, password, email_verified_at, role_id, user_type, first_name, last_name, user_image, user_phone_otp, user_device_token, user_device_type, user_access_token, firebase_user_key, dob, gender, intrest_gender, nationality, current_status, about_me, remember_token, created_at, updated_at, user_status, deleted_at) FROM stdin;
1	Admin	admin@admin.com	971	112233445566778899	0	$2y$10$4CKClSnfh0w959jNrsJyl.8/oowWbizHIg4FrOlXxfgtYYBU6Y6jK	\N	0	1	\N	\N	\N	\N	\N	\N	\N	\N	\N	1	13	0	0	\N	\N	\N	\N	1	\N
2	Accountant	account@test.com	91	264564	1	$2y$10$4CKClSnfh0w959jNrsJyl.8/oowWbizHIg4FrOlXxfgtYYBU6Y6jK	2023-03-13 16:17:50	4	2	Sooraj	Sabu		\N	\N	\N	\N	\N	\N	1	13	0	0	\N	\N	2023-03-13 16:17:50	2023-03-13 16:17:50	1	\N
\.


--
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.users_id_seq', 2, true);


--
-- Name: categories categories_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.categories
    ADD CONSTRAINT categories_pkey PRIMARY KEY (category_id);


--
-- Name: category_languages category_languages_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.category_languages
    ADD CONSTRAINT category_languages_pkey PRIMARY KEY (category_lang_id);


--
-- Name: countries countries_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.countries
    ADD CONSTRAINT countries_pkey PRIMARY KEY (country_id);


--
-- Name: country_languages country_languages_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.country_languages
    ADD CONSTRAINT country_languages_pkey PRIMARY KEY (country_lang_id);


--
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- Name: languages languages_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.languages
    ADD CONSTRAINT languages_pkey PRIMARY KEY (language_id);


--
-- Name: malls malls_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.malls
    ADD CONSTRAINT malls_pkey PRIMARY KEY (mall_id);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: personal_access_tokens personal_access_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.personal_access_tokens
    ADD CONSTRAINT personal_access_tokens_pkey PRIMARY KEY (id);


--
-- Name: personal_access_tokens personal_access_tokens_token_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.personal_access_tokens
    ADD CONSTRAINT personal_access_tokens_token_unique UNIQUE (token);


--
-- Name: role_permissions role_permissions_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.role_permissions
    ADD CONSTRAINT role_permissions_pkey PRIMARY KEY (permission_id);


--
-- Name: type_of_stores type_of_stores_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.type_of_stores
    ADD CONSTRAINT type_of_stores_pkey PRIMARY KEY (type_of_store_id);


--
-- Name: user_roles user_roles_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.user_roles
    ADD CONSTRAINT user_roles_pkey PRIMARY KEY (role_id);


--
-- Name: users users_phone_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_phone_unique UNIQUE (phone);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: password_resets_email_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX password_resets_email_index ON public.password_resets USING btree (email);


--
-- Name: personal_access_tokens_tokenable_type_tokenable_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX personal_access_tokens_tokenable_type_tokenable_id_index ON public.personal_access_tokens USING btree (tokenable_type, tokenable_id);


--
-- PostgreSQL database dump complete
--

