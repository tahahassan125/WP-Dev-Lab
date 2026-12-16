# WordPress Local Development Setup
## Designces Core – LocalWP + GitHub Junction Workflow

**Purpose:** LocalWP par WordPress development environment setup karna aur Git repository ke actual theme folder ko Windows Directory Junction ke zariye WordPress themes directory se connect karna.

---

## 1. Software Installation

Maine apne Windows PC par ye development tools install kiye:

- LocalWP – Local WordPress development environment.
- Git – Version control system.
- Visual Studio Code – Code editor.
- Git Bash – Git commands aur terminal workflow.

### Git Installation Settings

Git install karte waqt ye settings select ki:

| Setting | Selected Option |
|---|---|
| HTTPS Transport | Use the native Windows Secure Channel library |
| Line Endings | Checkout Windows-style, commit Unix-style line endings |
| Terminal | Use MinTTY |
| File System Caching | Enabled |
| Symbolic Links | Disabled |
| Default Branch | Override default branch name |
| Branch Name | `main` |

**Important:** Git ki symbolic links setting aur Windows Directory Junction alag concepts hain. Junction create karne ke liye Git ka symbolic links option enable karna zaroori nahi.

---

## 2. GitHub Repository Structure

Meri GitHub repository ka naam:

`WP-Dev-Lab`

Repository ka local path:

```text
C:\Users\Taha\Desktop\WP-Dev-Lab
```

Is repository ke andar mera actual WordPress theme folder hai:

```text
C:\Users\Taha\Desktop\WP-Dev-Lab\designces-core
```

**Important:** Ye actual theme folder hai. Ismein theme ki original files aur Git repository ka version control maintain hota hai.

---

## 3. LocalWP Site Creation

LocalWP mein ek new WordPress site create ki.

### Site Settings

| Setting | Value |
|---|---|
| Site Name | `designces-dev` |
| Local Site Domain | `designces-dev.local` |
| Local Site Path | `~/Local Sites/designces-dev` |
| Environment | Preferred |

LocalWP ne fresh WordPress installation successfully complete ki.

### WordPress Installation Path

```text
C:\Users\Taha\Local Sites\designces-dev\app\public
```

WordPress ke important folders:

```text
public/
├── wp-admin/
├── wp-content/
├── wp-includes/
├── wp-config.php
└── WordPress core files
```

---

## 4. Understanding the Directory Junction

Maine apne actual Git theme folder ko WordPress installation ke andar duplicate nahi kiya.

Iske bajaye Windows Directory Junction create ki.

### Actual Theme Location

```text
C:\Users\Taha\Desktop\WP-Dev-Lab\designces-core
```

### WordPress Themes Directory

```text
C:\Users\Taha\Local Sites\designces-dev\app\public\wp-content\themes
```

### Junction Location

```text
C:\Users\Taha\Local Sites\designces-dev\app\public\wp-content\themes\designces-core
```

Junction ka purpose ye hai ke WordPress ko theme apni normal themes directory mein nazar aaye, jabke actual theme files Desktop par Git repository ke andar hi rahen.

---

## 5. Creating the Directory Junction

Maine Windows Administrator Command Prompt open kiya.

Phir ye command execute ki:

```cmd
mklink /J "C:\Users\Taha\Local Sites\designces-dev\app\public\wp-content\themes\designces-core" "C:\Users\Taha\Desktop\WP-Dev-Lab\designces-core"
```

### Command Explanation

- `mklink` – Windows mein link create karne ki command.
- `/J` – Directory Junction create karta hai.
- First path – Junction ki location.
- Second path – Actual target folder.

### Successful Output

```text
Junction created for
C:\Users\Taha\Local Sites\designces-dev\app\public\wp-content\themes\designces-core
<<===>>
C:\Users\Taha\Desktop\WP-Dev-Lab\designces-core
```

Is output ka matlab hai ke Junction successfully create ho gaya.

---

## 6. Verifying the Junction

Junction verify karne ke liye ye command execute ki:

```cmd
dir /al "C:\Users\Taha\Local Sites\designces-dev\app\public\wp-content\themes"
```

### Verified Output

```text
<JUNCTION> designces-core
[C:\Users\Taha\Desktop\WP-Dev-Lab\designces-core]
```

Is output se confirm hua ke WordPress themes directory ka `designces-core` actual Desktop theme folder ko point kar raha hai.

---

## 7. Final Folder Structure

```text
Desktop/
└── WP-Dev-Lab/
    └── designces-core/
        ├── assets/
        ├── inc/
        ├── template-parts/
        ├── functions.php
        ├── style.css
        └── other theme files


Local Sites/
└── designces-dev/
    └── app/
        └── public/
            └── wp-content/
                └── themes/
                    └── designces-core/
                        └── [Directory Junction]
```

*Note: Theme ke andar listed folders illustrative hain; actual structure repository ke mutabiq ho sakta hai.*

---

## 8. How the Development Workflow Works

Ab development ka workflow is tarah kaam karega:

1. Visual Studio Code mein actual theme folder open karna:

   `C:\Users\Taha\Desktop\WP-Dev-Lab\designces-core`

2. Theme files mein changes karna.

3. Git Bash mein changes stage aur commit karna:

   ```bash
   git add .
   git commit -m "Update Designces Core theme"
   ```

4. Changes GitHub par push karna:

   ```bash
   git push
   ```

5. LocalWP mein `designces-dev` WordPress site open karna.

6. WordPress junction ke through Desktop wale actual theme folder ki updated files load karega.

**Result:** Theme ki duplicate copies maintain karne ki zaroorat nahi. Git, VS Code aur LocalWP ek hi actual theme folder use karte hain.

---

## 9. Important Maintenance Rules

- Actual `designces-core` folder ko Desktop ke `WP-Dev-Lab` repository mein maintain karna hai.
- LocalWP ke themes folder mein junction ko normal folder samajh kar replace nahi karna.
- Theme folder ko move ya rename karne se junction ka target break ho sakta hai.
- Agar junction delete karna ho to sirf link remove karna hai, actual target folder nahi.
- Windows reinstall se pehle Git repository ka backup rakhna hai.
- GitHub backup complete WordPress website ka backup nahi hota. Database aur uploads ka separate backup bhi zaroori hai.

---

## 10. Final Achievement

**Successfully configured:**

- Git and Git Bash.
- GitHub repository `WP-Dev-Lab`.
- LocalWP site `designces-dev`.
- Actual theme folder on Desktop.
- Windows Directory Junction between Git theme and LocalWP.
- Junction verification through Command Prompt.

**Final Architecture:**

GitHub → Local Repository (`WP-Dev-Lab`) → Actual Theme (`designces-core`) → Windows Junction → LocalWP WordPress.

