# Quickstart with Docker Compose

A standalone Docker Compose quickstart is not available at the moment. The compose file in this repository (`docker-compose.appliance.yml`) is a template: the package build fills in its image tags, and the installer prepares the host directories it needs. It does not run on its own.

To evaluate sos-vault, use the packaged install in [`INSTALL.md`](INSTALL.md). It runs the same containers and sets them up for you. The hardware figures listed there are recommendations: the installer warns, rather than fails, on smaller machines, so a test VM is fine.
