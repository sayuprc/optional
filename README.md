# Optional

A PHP Optional<T> library for handling optional values, inspired by Java's Optional and Rust's Option.

## Requirements

- PHP 8.4 or higher

## Development Setup

This project uses Docker/Docker Compose for development and mise for task running.

### Prerequisites

- Docker and Docker Compose
- [mise](https://mise.jdx.dev/) (optional, but recommended for task running)

### Setup with mise

1. Install mise if you haven't already:
```bash
curl https://mise.run | sh
```

2. Install dependencies:
```bash
mise run install
```

3. Start the Docker containers:
```bash
mise run up
```

### Setup without mise

1. Build and start Docker containers:
```bash
docker compose build
docker compose up -d
```

2. Install dependencies:
```bash
docker compose run --rm php composer install
```

## Available Commands

If using mise, you can run these commands with `mise run <command>`:

- `install` - Install dependencies
- `update` - Update dependencies
- `test` - Run tests
- `test-coverage` - Run tests with coverage report
- `shell` - Open bash shell in PHP container
- `php` - Run PHP command in container
- `composer` - Run composer command
- `up` - Start Docker containers
- `down` - Stop Docker containers
- `build` - Build Docker containers
- `clean` - Clean up Docker resources

Without mise, use Docker Compose directly:

```bash
docker compose run --rm php composer install
docker compose run --rm php vendor/bin/phpunit
docker compose run --rm php php your-script.php
```

## Usage

```php
use Sayuprc\Optional\Optional;

// Create an Optional with a value
$optional = Optional::of('Hello');

// Create an empty Optional
$empty = Optional::empty();

// Create an Optional that may be null
$maybeNull = Optional::ofNullable($possiblyNullValue);
```

## Running Tests

```bash
# With mise
mise run test

# Without mise
docker compose run --rm php vendor/bin/phpunit
```

## License

MIT
