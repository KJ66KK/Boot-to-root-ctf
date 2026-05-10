Harry Potter themed boot-to-root CTF
[![OS](https://img.shields.io/badge/OS-Ubuntu%2022.04-blue)](https://ubuntu.com/)
[![Vulnerability](https://img.shields.io/badge/Vulnerability-SQL%20Injection-orange)](#)
[![Security](https://img.shields.io/badge/Security-Hardening-red)](#)

This is a Harry Potter themed ctf, it is an intentionally vulnerable Linux virtual machine (OVA) designed for penetration testing practice. This "Boot-to-Root" challenge requires researchers to move from external reconnaissance to internal system compromise using a variety of web exploitation and privilege escalation techniques.

---

##  Technical Implementation

### **Core Infrastructure**
* **Operating System:** Ubuntu 22.04 LTS
* **Web Server:** Apache2
* **Database:** MariaDB (SQL)
* **Backend:** PHP (v8.x)

### **Vulnerabilities & Security Concepts**
* **Reconnaissance:** Hashed directory discovery and source code analysis.
* **Steganography:** Data exfiltration hidden within digital assets using `steghide`.
* **Web Exploitation:** Authentication bypass via manual SQL Injection (SQLi).
* **System Hardening:** Custom SSH restrictions and granular Linux file system permissions.
* **Privilege Escalation:** Exploiting misconfigured environment variables and permissions to gain root access.

---

##  Deployment & Integrity

Because of the file size, the Virtual Machine appliance (.OVA) is hosted externally. IMPORTANT: Please verify the file integrity using the provided hash before importing it into VirtualBox or VMware.

* **Download Link:** [https://drive.google.com/file/d/1D2zcV0sPjibceuoEwq4M_SFqWsF7aaYu/view?usp=drive_link]
* **SHA-1 Hash:** `55844ee07db7a67d05368b91c097edce86464180`

---

##  The Attack Path (Spoilers)

1.  **Reconnaissance:** Identify the hidden directory using MD5 cracking tools.
2.  **Infiltration:** Extract hidden credentials from the "castle imagery" provided on the landing page.
3.  **Exploitation:** Use identified credentials and SQL Injection to dump the MariaDB `students` table.
4.  **Escalation:** Pivot from the `malfoy` user to `root` by identifying and bypassing system-level restrictions.

---

##  Repository Structure

* `/src`: The vulnerable PHP frontend and CSS styling.
* `/db`: SQL scripts and the Entity-Relationship (ER) model for the database.
* `/docs`: Detailed walkthroughs and security mitigation strategies.

---

##  Disclaimer
This project is for educational purposes only. It should only be deployed in isolated, legal lab environments. The vulnerabilities included are intentional and do not represent secure coding standards.

---

**Author:** [Khalid Aljubaily/KJ66KK]  
**Education:** Bachelors: Computer Science 
