"""A tiny sample script for testing. Run with: python3 sample_test.py"""

def greet(name: str = "world") -> str:
    return f"Hello, {name}!"


if __name__ == "__main__":
    print(greet())
