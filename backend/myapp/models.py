from django.db import models

class Course(models.Model):
    title = models.CharField(max_length=120)
    description = models.TextField(max_length=500)
    author = models.CharField(max_length=80)
    price = models.IntegerField()

    def __str__(self):
        return self.title
