
## Porject Setup of Laundry HR Management System

As of November 7 2024, this system can check up to attendance report and overtime report by syncing data from ZKT Eco K30 fingerprint device. This project is run by using local server. For the Server Operating System, we used Windows Server. For the device connection, we need router first. We connect fingerprint device andIn the Windows Server, ubuntu virual machine is created using Hyper-V. 

### Version 

- PHP 8.1
- Laravel 10.10


### Setup in Windows Server

Go to the ZKT Eco Application's folder first, then check its database with name, ATT2000.MDB and turn sharing on function. Go to run box and type nmcp.cpl and check network adapter for the Hyper-V. Give it to IPv4 static IP address depending on your router setting. 

### Setup in Hyper-V Ubuntu VM

Firstly, create static ip address for ubuntu VM. Then, mount the Windows MDB databse file to ubuntu VM. Below command is for installing mounting tools. You need to change your windows server information in the mouting command.

```
sudo apt update
sudo apt install cifs-utils
sudo mkdir /opt/zktEco
sudo mount -t cifs -o username=your_username,password=your_password //IP_ADDRESS/ShareName /opt/zktEco
```
For automatically mounting with windows file, you need to edit that file.
```
sudo nano /etc/fstab
```
Then add the below command.
```
//IP_ADDRESS/ShareName /opt/zktEco cifs credentials=/etc/samba/credentials,uid=1000,gid=1000 0 0
```

### Convert .MDB to .CSV
```
sudo mkdir /opt/csv
sudo nano /opt/bash.sh
```
Add this in the bash.sh

```
#!/bin/bash

# Export checkinout table to CSV
mdb-export /opt/zktEco/ATT2000.MDB checkinout > /opt/csv/checkinout.csv

# Export userinfo table to CSV
mdb-export /opt/zktEco/ATT2000.MDB userinfo > /opt/csv/userinfo.csv

echo "Export complete."
```

### Docker Setup

 Setup for this system is very simple using docker-compose. Just change the open port and free container name which mean not same with the exisitng dockerncontainer name of your host machine in docker-compose.yml file and just type two command to run the system. First one is 

```
docker compose build
```
After first one finished, just type the below one
```
docker compose up -d
```

After that you can run the system by calling the port that is for the nginx container.

### Must Run CRON 

You need to run the below two commands after the time user click download attendance log in the zkt Eco application. Just discuess with customer and edit that in crontab -e with sudo. YYYY-MM-DD must be today date.

```
0 10 * * * bash /opt/bash.sh
0 10 * * * docker exec -it laundry_hr_web php /var/www/laundry_hr/artisan employee:attendance_data --start="$(date +\%Y-\%m-\%d)" --end="$(date +\%Y-\%m-\%d)" >> /dev/null 2>&1
```














